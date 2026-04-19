var con = require('../../../config/database');
var globals = require('../../../config/constants');
var common = require('../../../config/common');
var template = require('../../../config/template');
var emailTemplate = require('../../../config/template');

var randomstring = require("randomstring");
var cryptoLib = require('cryptlib');
var asyncLoop = require('node-async-loop');
var dateFormat = require('dateformat');
var shaKey = cryptoLib.getHashSha256(globals.key, 32);
const moment = require('moment-timezone');

var lang = require('../../../config/language');

var User = {

    /*User login*/
    login: function (req, callback) {
        var response = {};
        var sql = "SELECT u.* , ud.currency FROM tbl_user u JOIN tbl_user_device ud ON ud.user_id = u.id where u.email = '" + req.email + "'";
        if(req.phone){
            sql = "SELECT u.* , ud.currency FROM tbl_user u JOIN tbl_user_device ud ON ud.user_id = u.id where u.country_code = '" + req.country_code + "'  AND u.phone = '" + req.phone + "'";
        }
        con.query(sql, function (err, user_result, fields) {
            if (!err) {
                if (user_result[0] != undefined) {
                    if (user_result[0].status == "Active") {
                            //Check password
                            common.encryption(req.password, function (password) {
                                if (user_result[0].password == password) {
                                    req.user_id = user_result[0].id;
                                    req.request_type = "Login";
                                    common.update_device(req.user_id, req, function (token) {

                                        if (user_result[0].fullname != '') {

                                                /*Update login status*/
                                                var login_params = {
                                                    latitude: (req.latitude != undefined) ? req.latitude : '',
                                                    longitude: (req.longitude != undefined) ? req.longitude : '',
                                                    last_login: dateFormat('yyyy-mm-dd HH:MM:ss'),
                                                    login: "Online"
                                                };
                                                User.update_user(req.user_id, login_params, function (user_upd) {
                                                    /*Get user details*/
                                                    User.get_user(req.user_id, function (response, err) {
                                                        callback(response, lang[req.language]['text_login_success'], '1');
                                                    });

                                                });
                                                
                                        } else {

                                            User.get_user(req.user_id, function (response, err) {
                                                callback(response, lang[req.language]['text_complete_profile_detail_notfound'], '10');
                                            });
                                        }
                                    });
                                } else {
                                    callback(null, lang[req.language]['text_email_password_is_not_valid'], '2');
                                }
                            });
                        

                    } else {
                        if (user_result[0].status == "Pending") {
                            callback(null, lang[req.language]['text_login_pending'], '3');
                        } else if (user_result[0].status == "Inactive") {
                            callback(null, lang[req.language]['text_login_inactive'], '3');
                        } else if (user_result[0].status == "Deleted") {
                            callback(null, lang[req.language]['text_login_deleted'], '3');
                        }
                    }
                } else {
                        callback(null, lang[req.language]['text_email_password_is_not_valid'], '2');
                }
            } else {
                callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
            }
        });
    },

    /*
    * Get user details
    */
    get_user: function (id, callback) {
        const currentDate = moment().tz("Asia/Dhaka");
        const date = currentDate.format('YYYY-MM-DD');

        con.query("SELECT u.* , IF(u.profile_image != '', CONCAT('" + globals.upload_url + 'user/' + "',u.profile_image),'profile_image') as profile_image , ud.token , ud.language , ud.device_id , ud.device_type , b.bank_name , b.account_number , b.account_holder_name , b.iban_number , b.nagad , b.bkash , IF((SELECT id FROM tbl_subscription_request where status = 'Active' AND user_id = u.id AND DATE('"+ date +"') between date(start_date) AND date(end_date) LIMIT 1) != '' , 1 , 0) as is_subscription , IF((SELECT id FROM tbl_subscription_request where status = 'Active' AND user_id = u.id AND DATE('"+ date +"') between date(start_date) AND date(end_date) LIMIT 1) != '' , (SELECT GROUP_CONCAT(s.name) FROM tbl_subscription_request sr JOIN tbl_subscription s ON s.id = sr.subscription_id where sr.status = 'Active' AND sr.user_id = u.id AND DATE('"+ date +"') between date(sr.start_date) AND date(sr.end_date) LIMIT 1) , '') as subscription_name , CASE WHEN (SELECT status FROM tbl_user_kyc WHERE user_id = u.id ORDER BY id DESC LIMIT 1) = 'Pending' THEN '2' WHEN (SELECT status FROM tbl_user_kyc WHERE user_id = u.id ORDER BY id DESC LIMIT 1) = 'Active' THEN '1' WHEN (SELECT status FROM tbl_user_kyc WHERE user_id = u.id ORDER BY id DESC LIMIT 1) IN ('Reject', 'Deleted') THEN '0' ELSE '0'END AS is_kyc , (SELECT reason FROM tbl_user_kyc WHERE user_id = u.id ORDER BY id DESC LIMIT 1) as kyc_failed  FROM tbl_user u JOIN tbl_user_device ud ON ud.user_id = u.id LEFT JOIN tbl_bank_detail b ON b.user_id = u.id WHERE u.id = ?", [id], function (error, result) {
            if (error) {
                callback(null, error.sqlMessage, '0')
            }
            else {
                if (result.length <= 0)
                    callback(null, lang['en']['text_user_detail_notfound'], '0');
                else {
                    if(result[0].token != ""){
                        common.tokenEncryption(result[0].token, function (response) {
                            result[0].encToken = response;
                            callback(result[0]);
                        });
                    }else{
                        callback(result[0]);
                    }
                }
            }
        });
    },


    /*Check unique value like email or phone number with country_code or social_id*/
    check_duplication: function (unique_key, type, user_id, language, callback) {
        if (unique_key.phone != '' && unique_key.phone != undefined) {
            var select = (type == 'edit') ? "SELECT * FROM tbl_user WHERE id != '" + user_id + "' AND country_code = '" + unique_key.country_code + "' AND phone = '" + unique_key.phone + "'" : "SELECT * FROM tbl_user WHERE country_code = '" + unique_key.country_code + "' AND phone = '" + unique_key.phone + "'";
            con.query(select, function (err, result, fields) {
                if (!err) {
                    if (result == '') {
                        if (unique_key.email != '' && unique_key.email != undefined) {
                            var select = (type == 'edit') ? "SELECT * FROM tbl_user WHERE id != '" + user_id + "' AND email = '" + unique_key.email + "'" : "SELECT * FROM tbl_user WHERE email = '" + unique_key.email + "'";
                            con.query(select, function (err, result, fields) {
                                if (!err) {
                                    if (result == '') {
                                        if (unique_key.social_id != '' && unique_key.social_id != undefined) {
                                            var select = (type == 'edit') ? "SELECT * FROM tbl_user WHERE id != '" + user_id + "' AND social_id = '" + unique_key.social_id + "'" : "SELECT * FROM tbl_user WHERE social_id = '" + unique_key.social_id + "'";
                                            con.query(select, function (err, result, fields) {
                                                if (!err) {
                                                    if (result == '') {
                                                        callback(true, lang[language]['text_field_is_available'].replace(/{field}/, unique_key.social_id), '1');
                                                        return;
                                                    } else {
                                                        callback(null, lang[language]['text_field_exist'].replace(/{field}/, unique_key.social_id), '0');
                                                        return;
                                                    }
                                                } else {
                                                    callback(null, lang[language]['text_rest_mysql_query_error'], '0');
                                                    return;
                                                }
                                            });
                                        } else {
                                            callback(true, lang[language]['text_field_is_available'].replace(/{field}/, unique_key.email), '1');
                                            return;
                                        }
                                    } else {
                                        callback(null, lang[language]['text_field_exist'].replace(/{field}/, unique_key.email), '0');
                                        return;
                                    }
                                } else {
                                    callback(null, lang[language]['text_rest_mysql_query_error'], '0');
                                    return;
                                }
                            });
                        } else {
                            if (unique_key.social_id != '' && unique_key.social_id != undefined) {
                                var select = (type == 'edit') ? "SELECT * FROM tbl_user WHERE id != '" + user_id + "' AND social_id = '" + unique_key.social_id + "'" : "SELECT * FROM tbl_user WHERE social_id = '" + unique_key.social_id + "'";
                                con.query(select, function (err, result, fields) {
                                    if (!err) {
                                        if (result == '') {
                                            callback(true, lang[language]['text_field_is_available'].replace(/{field}/, unique_key.social_id), '1');
                                            return;
                                        } else {
                                            callback(null, lang[language]['text_field_exist'].replace(/{field}/, unique_key.social_id), '0');
                                            return;
                                        }
                                    } else {
                                        callback(null, lang[language]['text_rest_mysql_query_error'], '0');
                                        return;
                                    }
                                });
                            } else {
                                callback(true, lang[language]['text_field_is_available'].replace(/{field}/, unique_key.country_code + unique_key.phone), '1');
                                return;
                            }
                        }
                    } else {
                        callback(null, lang[language]['text_field_exist'].replace(/{field}/, unique_key.country_code + unique_key.phone), '0');
                        return;
                    }
                } else {
                    callback(null, lang[language]['text_rest_mysql_query_error'], '0');
                    return;
                }
            });
        }
        else {
            if (unique_key.email != '' && unique_key.email != undefined) {
                var select = (type == 'edit') ? "SELECT * FROM tbl_user WHERE id != '" + user_id + "' AND email = '" + unique_key.email + "'" : "SELECT * FROM tbl_user WHERE email = '" + unique_key.email + "'";
                con.query(select, function (err, result, fields) {
                    if (!err) {
                        if (result == '') {
                            if (unique_key.social_id != '' && unique_key.social_id != undefined) {
                                var select = (type == 'edit') ? "SELECT * FROM tbl_user WHERE id != '" + user_id + "' AND social_id = '" + unique_key.social_id + "'" : "SELECT * FROM tbl_user WHERE social_id = '" + unique_key.social_id + "'";
                                con.query(select, function (err, result, fields) {
                                    if (!err) {
                                        if (result == '') {
                                            callback(true, lang[language]['text_field_is_available'].replace(/{field}/, unique_key.social_id), '1');
                                            return;
                                        } else {
                                            callback(null, lang[language]['text_field_exist'].replace(/{field}/, unique_key.social_id), '0');
                                            return;
                                        }
                                    } else {
                                        callback(null, lang[language]['text_rest_mysql_query_error'], '0');
                                        return;
                                    }
                                });
                            } else {
                                callback(true, lang[language]['text_field_is_available'].replace(/{field}/, unique_key.email), '1');
                                return;
                            }
                        } else {
                            callback(null, lang[language]['text_field_exist'].replace(/{field}/, unique_key.email), '0');
                            return;
                        }
                    } else {
                        callback(null, lang[language]['text_rest_mysql_query_error'], '0');
                        return;
                    }
                });
            } else {
                if (unique_key.social_id != '' && unique_key.social_id != undefined) {
                    var select = (type == 'edit') ? "SELECT * FROM tbl_user WHERE id != '" + user_id + "' AND social_id = '" + unique_key.social_id + "'" : "SELECT * FROM tbl_user WHERE social_id = '" + unique_key.social_id + "'";
                    con.query(select, function (err, result, fields) {
                        if (!err) {
                            if (result == '') {
                                callback(true, lang[language]['text_field_is_available'].replace(/{field}/, unique_key.social_id), '1');
                                return;
                            } else {
                                callback(null, lang[language]['text_field_exist'].replace(/{field}/, unique_key.social_id), '0');
                                return;
                            }
                        } else {
                            callback(null, lang[language]['text_rest_mysql_query_error'], '0');
                            return;
                        }
                    });
                } else {
                    callback(null, lang[language]['text_rest_invalid_details'], '0');
                    return;
                }
            }
        }
    },


    /*Insert user Details OR signup*/
    add_user: function (req, callback) {
        var password = '';
        if (req.password != undefined) {
            common.encryption(req.password, function (response) {
                password = response;
            });
        }

        var params = {
            country_code: (req.country_code != undefined) ? req.country_code : '',
            phone: (req.phone != undefined) ? parseInt(req.phone) : '',
            // short_code: (req.short_code != undefined) ? req.short_code : '',
            email: (req.email != undefined) ? req.email : '',
            fullname: (req.fullname != undefined) ? req.fullname : '',
            password: password,
            latitude: (req.latitude != undefined) ? req.latitude : '',
            longitude: (req.longitude != undefined) ? req.longitude : '',
            referral_code: randomstring.generate(8),
            last_login: dateFormat('yyyy-mm-dd HH:MM:ss'),
            login: "Online",
            national_id : (req.national_id) ? req.national_id : ""
        };

        User.check_referral_code(req,function(referral_id , code){
            params.referral_id = referral_id;
            con.query('INSERT INTO tbl_user SET ?', params, function (err, result, fields) {
                if (!err) {
                    var user_id = result.insertId;
                    User.check_free_sub(user_id, function (sub_status) {
                        common.add_device(user_id, req, function (token) {
                            User.get_user(user_id, function (response, msg, code) {
                                if (response == null) {
                                    callback(null, lang[req.language]['text_user_detail_notfound'], '2');
                                } else {
                                    callback(response, lang[req.language]['text_signup_success'], '1');
                                }
                            });
                        });
                    });
                } else {
                    callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
                }
            });
        });
    },

    check_referral_code: function(req,callback){
        if(req.referral_code && req.referral_code !=''){
            con.query(`SELECT id FROM tbl_user where referral_code = '${req.referral_code}'`,function(ref_err,ref_data){
                if(ref_data.length > 0){
                    callback(ref_data[0].id , 1);
                }else{
                    callback('0' , 0);
                }
            });
        }else{
            callback('0' , 1);
        }
    },
    check_free_sub: function (user_id, callback) {
        con.query(`SELECT * FROM tbl_subscription where is_free = '1' AND status = 'Active' order by id desc limit 1;`, function (err, result) {
            if (!err) {
                if (result.length > 0) {
                    const currentDate = moment().tz("Asia/Dhaka");
                    const date = currentDate.format('YYYY-MM-DD');
                    const newDate = currentDate.add(result[0].month, 'days').format('YYYY-MM-DD');
                    let params = {
                        user_id:user_id,
                        subscription_id:result[0].id,
                        status:"Active",
                        start_date:date,
                        end_date:newDate,
                        per:result[0].percentage,
                        bal:result[0].price,
                        is_free : '1'
                    }
                    con.query('INSERT INTO tbl_subscription_request SET ?', params, function (err1, result1, fields1) {
                        callback('1');
                    });
                } else {
                    callback('0');
                }
            } else {
                callback('0');
            }
        });
    },

    check_referral_reward:function(req,callback){
        con.query(`SELECT is_referral_earning , referral_id FROM tbl_user where id = "${req.user_id}" limit 1`,function(err,result){
            if(!err){
                con.query(`UPDATE tbl_user SET is_referral_earning = '1' WHERE id = '${req.user_id}';`, function (err2, result2){
                    if(result[0].referral_id !='0'){ // result[0].is_referral_earning == '0' && 
                        
                        con.query(`SELECT u.id AS level_1_id, 
                            u.fullname AS level_1_name,
                            u1.id AS level_2_id, 
                            u1.fullname AS level_2_name,
                            u2.id AS level_3_id, 
                            u2.fullname AS level_3_name
                            FROM tbl_user u
                            LEFT JOIN tbl_user u1 ON u.referral_id = u1.id
                            LEFT JOIN tbl_user u2 ON u1.referral_id = u2.id
                            WHERE u.id = '${result[0].referral_id}';`,function(err1,result1){
                            if(result1.length > 0){
                                let data = [{id:result1[0].level_1_id , per : 7 , name:result1[0].level_1_name }];
                                if(result1[0].level_2_id != null){
                                    data.push({id:result1[0].level_2_id , per : 4, name:result1[0].level_2_name});
                                }
                                if(result1[0].level_3_id != null){
                                    data.push({id:result1[0].level_3_id , per : 3 ,name:result1[0].level_3_name});
                                }
                                // for (const item of data) {
                                //     User.give_referral_reward(item,function(status){});
                                // }
                                asyncLoop(data, function (item, next) {
                                    User.give_referral_reward(item,req.user_id,req.sub_id,function(status){
                                        next();
                                    });
                                }, function () {
                                    callback(true ,lang[req.language]['api_data'], '1');
                                });
                                
                            }else{
                                callback(null, lang[req.language]['api_no_data'], '0');
                            }
                        });
                        
                    }else{
                        callback(null, lang[req.language]['api_no_data'], '0');
                    }
                });
            }else{
                callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
            }
        });
    },

    give_referral_reward: function(req,by_user_id,sub_id,callback){
        // con.query(`SELECT IF(SUM(s.price) != "" , SUM(s.price) , 0) as total_price
        //             FROM tbl_subscription_request sq
        //             JOIN tbl_subscription s ON s.id = sq.subscription_id
        //             Where sq.status = 'Active' AND sq.user_id = '${req.id}' AND CURDATE() BETWEEN date(sq.start_date) AND date(sq.end_date);`,function(err,result){
        con.query(`SELECT s.price as total_price FROM tbl_subscription s 
            JOIN tbl_subscription_request sq ON sq.subscription_id = s.id 
            where sq.id = "${sub_id}";`,function(err,result){
                        if(result.length > 0){
                            // console.log(sub_id,' sub_id');
                            // console.log(result,' result');
                            
                            let total_price = Number(result[0].total_price);
                            let per = req.per;
                            let amount = (Number(total_price) * Number(per)) / 100;
                            // console.log(amount);
                            // console.log(per);
                            
                            con.query(`UPDATE tbl_user SET earning = earning + ${amount} , referral_eaning = referral_eaning + ${amount} WHERE id = '${req.id}';`, function (err2, result2) {
                                //Send push notification
                                var title = 'Referral Win';
                                var notification = {
                                    reference_id: req.id,
                                    sender_id: '0',
                                    sender_type: '1',
                                    receiver_id: req.id,
                                    receiver_type: '1',
                                    others: req.id,
                                    notification_type: 'referral_win',
                                    message: "Congratulations! You've won a referral reward. Enjoy your well-deserved prize!",       
                                    title: 'Referral Win',
                                    notification_for: 1,
                                    status: "0",
                                };
                                //Send push notification
                                const push_data = {
                                    alert: { title: title, body: notification.message}, 
                                    custom: { 
                                        title: globals.app_name, 
                                        body: notification.message,
                                        message: {
                                            title: globals.app_name, 
                                            message: notification.message,
                                            reference_id: notification.reference_id,
                                            flag: notification.notification_type
                                        },
                                        reference_id: notification.reference_id,
                                        flag: notification.notification_type
                                    },
                                    topic: globals.bundle_id,
                                };
                                var notification_params = {
                                    user_id: notification.receiver_id,
                                    user_type: notification.receiver_type,
                                    notification: notification,
                                    push_data: push_data,
                                    add_notification:'Yes',
                                }
                                // console.log("done");
                                /* Send notification to customer */
                                common.send_push_notification(notification_params);    

                                var params = {
                                    user_id: req.id,
                                    by_user_id: by_user_id,
                                    amount: amount,
                                    per: req.per
                                }
                                con.query('INSERT INTO tbl_user_referral_earn SET ?', params, function (err, result) {
                                    callback(1);
                                });
                                
                            })

                        }else{
                            callback(0);
                        }
                    })
    },


    /* Edit profile */
    edit_profile: function (req, callback) {
        var params = {
            fullname: req.fullname,
            country_code: req.country_code,
            // short_code: req.short_code ? req.short_code : '',
            phone: parseInt(req.phone),
        };
        if (req.email != undefined && req.email != '') {
            params.email = req.email;
        }
        if (req.profile_image != undefined) {
            params.profile_image = req.profile_image;
        }
        if (req.national_id != undefined) {
            params.national_id = req.national_id;
        }
        con.query("UPDATE tbl_user SET ? WHERE id = '" + req.user_id + "' ", params, function (err, result, fields) {
            if (!err) {
                /* Get user detail */
                User.get_user(req.user_id, function (response, err) {
                    callback(response, lang[req.language]['text_profile_edit_success'], '1');
                });
            } else {
                callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
            }
        });
    },

    /* Change password */
    change_password: function (req, callback) {
        var old_password = '';
        common.encryption(req.old_password, function (response) {
            old_password = response;
        })
        var new_password = '';
        common.encryption(req.new_password, function (response) {
            new_password = response;
        })
        con.query("SELECT id FROM tbl_user WHERE id = '" + req.user_id + "' AND password = '" + old_password + "'", function (error, user_result) {
            if (error) {
                callback(null, error.sqlMessage, '0')
            }
            else {
                if (user_result.length <= 0) {
                    callback(null, lang[req.language]['text_old_password_notmatch'], '2');
                }
                else {
                    /*Check old password and new password are same or not*/
                    if (req.old_password == req.new_password) {
                        callback(null, lang[req.language]['text_old_new_password_same'], '2');
                    }
                    else {
                        //Update new password
                        var upd_params = {
                            password: new_password,
                        };
                        con.query("UPDATE tbl_user SET ? WHERE id = '" + req.user_id + "'", upd_params);
                        callback(user_result[0], lang[req.language]['text_changepassword_success'], '1');
                    }
                }
            }
        });
    },

    /*
    * Update user
    */
    update_user: function (user_id, params, callback) {
        con.query("UPDATE tbl_user SET ? WHERE id = '" + user_id + "'", params, function (error, result, fields) {
            if (error) {
                callback(null, error.sqlMessage);
            } else {
                callback(result.affectedRows);
            }
        });
    },

    /* Logout */
    logout: function (req, callback) {
        var params = {
            login: 'Offline',
        }
        User.update_user(req.user_id, params, function (upd_user) { });
        common.delete_user_token(req.user_id);
        callback(true, lang[req.language]['text_logout_success'], '1');
    },

    /* Check duplication for Forgot password */
    check_forgot: function (params, callback) {
        con.query("SELECT id, signup_type FROM tbl_user WHERE country_code = '" + params.country_code + "' AND phone = '" + parseInt(params.phone) + "'", function (error, result, fields) {
            if (error) {
                callback(null, error.sqlMessage, '0')
            }
            else {
                if (result.length <= 0) {
                    callback(null, lang[params.language]['text_phone_not_registered_yet'], '2');
                }
                else {
                    callback(null, lang[params.language]['text_phone_registered'], '1');
                }
            }
        });
    },

   
    /* Forgot password */
    forgot_password: function (params, callback) {
        con.query("SELECT id, fullname FROM tbl_user WHERE email = '" + params.email + "'", function (error, result, fields) {
            if (error) {
                callback(null, error.sqlMessage, '0')
            }
            else {
                if (result.length <= 0) {
                    callback(null, lang[params.language]['text_email_id_not_registered_yet'], '2');
                }
                else {
                    /*Need to send OTP on email*/

                        common.randomOtpGenerator(function (randomotp) {
                            
                            var token = Math.round((new Date()).getTime() / 100) + result[0].id + randomstring.generate(24);
                            var device_params = {
                                token: token,
                            }
                            var data = {
                                otp: randomotp,
                                first_name: result[0].fullname
                            };

                            var otp = randomotp;

                            emailTemplate.reset_password(data, function (emailTemplate) {
                                common.send_mail(params.email, "Reset Password", emailTemplate,otp, function (isSend) {
                                    con.query("UPDATE tbl_user_device SET ? WHERE user_id = '" + result[0].id + "'", device_params, function (err, result, fields) {
                                        callback({ token: token, otp: otp }, lang[params.language]['text_verify_phone_email'].replace(/{field}/, params.email), '1');
                                    });
                                });
                            });
                        });
                    
                }
            }
        });
    },

    /* Reset password */
    reset_password: function (req, callback) {

        con.query(`SELECT password FROM tbl_user WHERE id = ${req.user_id}`, function (err, result1) {

            var password_updated = '';
            common.encryption(req.new_password, function (response) {
                password_updated = response;
            })

            if (result1[0].password == password_updated) {
                callback(null, lang[req.language]['text_old_new_password_same'], '2');
            } else {

                var params = {
                    password: password_updated,
                };
                con.query("UPDATE tbl_user SET ? WHERE id = '" + req.user_id + "' ", params, function (err, result, fields) {
                    if (!err) {
                        callback(true, lang[req.language]['text_password_reset_success'], '1');
                    } else {
                        callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
                    }
                });
            }

        });

    },


    /* Delete Account */
    delete_account: function (req, callback) {

        con.query(`SELECT * FROM tbl_user WHERE id = '${req.user_id}';`, function (err, result) {
            if (!err) {
                if (result.length > 0) {
                    var update_data = {
                        phone: result[0].phone + '_Deleted',
                        email: result[0].email + '_Deleted',
                        profile_image: 'default_user_image.jpg',
                        status: 'Deleted',
                    };

                    con.query(`UPDATE tbl_user SET ? WHERE id = '${req.user_id}';`, update_data, function (err1, result1) {
                        if (!err1) {
                            var data = {
                                token: '',
                                device_id: '',
                            }
                            con.query(`UPDATE tbl_user_device SET ? WHERE user_id = '${req.user_id}';`, data, function (err2, result2) {
                                if (!err2) {
                                    callback(null, lang[req.language]['text_rest_account_delete_success'], '1');
                                } else {
                                    callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
                                }
                            });
                        } else {
                            callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
                        }
                    });

                } else {
                    callback(null, lang[req.language]['text_rest_user_notfound'], '2');
                }
            } else {
                callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
            }
        });

    },


    /* Get user list */
    api_user_list: function (callback) {
        con.query("SELECT u.*, ud.* FROM tbl_user as u JOIN tbl_user_device as ud ON ud.user_id = u.id", function (err, result, fields) {
            if (!err && (result[0] != undefined)) {
                callback(result)
            } else {
                callback(null)
            }
        });
    },


    /* Add bank */
    add_bank: function (req, callback) {

        con.query(`SELECT id FROM tbl_bank_detail WHERE user_id = ${req.user_id}`, function (err1, result1) {
            if(!err1){
                if(result1.length > 0){
                    var params = {
                        bank_name: req.bank_name,
                        account_number: req.account_number,
                        account_holder_name: req.account_holder_name,
                        iban_number: req.iban_number
                    }
                    con.query(`UPDATE tbl_bank_detail SET ? WHERE id = '${result1[0].id}';`, params, function (err, result) {
                        callback(true, lang[req.language]['text_user_bank_update'], '1');
                    });
                }else{
                    var params = {
                        user_id: req.user_id,
                        bank_name: req.bank_name,
                        account_number: req.account_number,
                        account_holder_name: req.account_holder_name,
                        iban_number: req.iban_number
                    }
                    con.query('INSERT INTO tbl_bank_detail SET ?', params, function (err, result) {
                        callback(true, lang[req.language]['text_user_bank_add'], '1');
                    });
                }
            }else{
                callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
            }
        });

    },


    /* Add Payment option */
    add_payment_option: function (req, callback) {

        con.query(`SELECT id FROM tbl_bank_detail WHERE user_id = '${req.user_id}'`, function (err1, result1) {
            if(!err1){
                if(result1.length > 0){
                    var params = {
                        nagad: (req.nagad) ? req.nagad : null,
                        bkash: (req.bkash) ? req.bkash : null,
                    }
                    con.query(`UPDATE tbl_bank_detail SET ? WHERE id = '${result1[0].id}';`, params, function (err, result) {
                        callback(true, lang[req.language]['text_user_payment_option_update'], '1');
                    });
                }else{
                    var params = {
                        user_id: req.user_id,
                        nagad: (req.nagad) ? req.nagad : null,
                        bkash: (req.bkash) ? req.bkash : null
                    }
                    con.query('INSERT INTO tbl_bank_detail SET ?', params, function (err, result) {
                        callback(true, lang[req.language]['text_user_payment_option_add'], '1');
                    });
                }
            }else{
                callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
            }
        });

    },

    // add_step: function(req,callback){
    //     con.query(`select if(sum(step) != '' , sum(step) , 0) as total_step FROM tbl_user_step WHERE user_id = '${req.user_id}' AND CURDATE() = DATE(insertdate);`,function(err,result){
    //         if(!err){
    //             let limit = 200;
    //             let total_step = Number(result[0].total_step);
    //             let req_step = Number(req.total_step)
    //             if(total_step >= limit ){
    //                 callback(null, lang[req.language]['text_today_limit_reach'], '0');
    //             }else{
    //                 con.query(`SELECT IF(u.percentage != '' , u.percentage , 0 ) as percentage , COUNT(sq.id) as total_sub
    //                 FROM tbl_subscription_request sq
    //                 JOIN tbl_user u ON u.id = sq.user_id
    //                 Where sq.status = 'Active' AND sq.user_id = '${req.user_id}' AND CURDATE() BETWEEN date(sq.start_date) AND date(sq.end_date);`,function(err1 , result1){
    //                     if(!err1){
    //                         let left_step = Number(limit) - Number(total_step);
    //                         let convert_step = ( left_step > req_step ) ? req_step : left_step;
    //                         let total_percentage = Number(result1[0].percentage) * Number(result1[0].total_sub);
    //                         let bal = total_percentage * convert_step;

    //                         con.query(`UPDATE tbl_user SET earning = earning + ${bal} WHERE id = '${req.user_id}';`, function (err2, result2) {
    //                             var params = {
    //                                 user_id: req.user_id,
    //                                 step: convert_step
    //                             }
    //                             con.query('INSERT INTO tbl_user_step SET ?', params, function (err, result) {
    //                                 callback(true, lang[req.language]['text_user_bal_add'], '1');
    //                             });
    //                         });
    //                     }else{
    //                         callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
    //                     }
    //                 });
    //             }
    //         }else{
    //             callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
    //         }
    //     });
    // },

    // add_step: function(req,callback){
    //     const currentDate = moment().tz("Asia/Kolkata");
    //     const date = currentDate.format('YYYY-MM-DD');
    //     console.log('req   step  ', req);
        

    //     con.query(`select if(sum(step) != '' , sum(step) , 0) as total_step FROM tbl_user_step WHERE user_id = '${req.user_id}' AND DATE('${date}') = DATE(insertdate);`,function(err,result){
    //         if(!err){
    //             let limit = 200;
    //             let total_step = Number(result[0].total_step);
    //             let req_step = Number(req.total_step);
    //             if(total_step >= limit ){
    //                 callback(null, lang[req.language]['text_today_limit_reach'], '0');
    //             }else{
    //                 const currentDate = moment().tz("Asia/Kolkata");
    //                 const date = currentDate.format('YYYY-MM-DD');
    //                 con.query(`SELECT * FROM tbl_subscription_request WHERE user_id = '${req.user_id}' AND status = 'Active' AND DATE('${date}') BETWEEN date(start_date) AND date(end_date)`,function(err1 , result1){
    //                     if(!err1){
    //                         let left_step = Number(limit) - Number(total_step);
    //                         let convert_step = ( left_step > req_step ) ? req_step : left_step;

    //                         if (result1.length > 0) {
    //                             if ((total_step + Number(convert_step) >= limit)) {
    //                                 asyncLoop(result1, function (item, next) {

    //                                     let earn = (Number(item.bal) * Number(item.per)) / 100;

    //                                     con.query(`UPDATE tbl_user SET earning = earning + ${earn} WHERE id = '${req.user_id}';`, function (err2, result2) {
    //                                         next();
    //                                     });
    //                                 }, function () {
    //                                     var params = {
    //                                         user_id: req.user_id,
    //                                         step: convert_step
    //                                     }
    //                                     con.query('INSERT INTO tbl_user_step SET ?', params, function (err, result) {
    //                                         callback(true, lang[req.language]['text_user_bal_add'], '1');
    //                                     });
    //                                 })
    //                             } else {
    //                                 var params = {
    //                                     user_id: req.user_id,
    //                                     step: convert_step
    //                                 }
    //                                 con.query('INSERT INTO tbl_user_step SET ?', params, function (err, result) {
    //                                     callback(true, lang[req.language]['text_user_bal_add'], '1');
    //                                 });
    //                             }

    //                         } else {
    //                             callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
    //                         }
    //                     }else{
    //                         callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
    //                     }
    //                 });
    //             }
    //         }else{
    //             callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
    //         }
    //     });
    // },

    add_step: async function (req) {

        console.log(req,' request');
        
        // const currentDate = moment().tz("Asia/Kolkata");
        // const date = currentDate.format('YYYY-MM-DD');
        const date = moment().tz("Asia/Dhaka").format("YYYY-MM-DD HH:mm:ss");
        const userId = req.user_id;
        const req_step = Number(req.total_step);
        const limit = 200;

        const conn = await con.promise().getConnection(); // start DB connection for transaction

        try {
            await conn.beginTransaction();

            // Lock user's step rows for today
            const [stepResult] = await conn.query(
                `SELECT IFNULL(SUM(step), 0) AS total_step 
             FROM tbl_user_step 
             WHERE user_id = ? AND DATE(insertdate) = DATE(?) 
             FOR UPDATE`,
                [userId, date]
            );

            const total_step = Number(stepResult[0].total_step);

            if (total_step >= limit) {
                await conn.rollback();
                conn.release();
                return { response: null, msg: lang[req.language]['text_today_limit_reach'], code: '0' };
            }

            // Fetch active subscriptions
            const [subsResult] = await conn.query(
                `SELECT * FROM tbl_subscription_request 
             WHERE user_id = ? AND status = 'Active' 
             AND DATE(?) BETWEEN DATE(start_date) AND DATE(end_date)`,
                [userId, date]
            );

            if (subsResult.length === 0) {
                await conn.rollback();
                conn.release();
                return { response: null, msg: lang[req.language]['text_rest_subcription_not_active'], code: '2' };
            }

            const left_step = limit - total_step;
            const convert_step = Math.min(left_step, req_step);

            // Calculate and update earnings
            if(total_step + convert_step >= limit){
                for (const item of subsResult) {
                    const earn = (Number(item.bal) * Number(item.per)) / 100;
                    await conn.query(`UPDATE tbl_user SET earning = earning + ? WHERE id = ?`, [earn, userId]);
                    // Daily earn
                    const insertParams = {
                        user_id: userId,
                        earn: earn,
                        per: item.per,
                        insertdate: date // ensure consistent value
                    };
                    await conn.query(`INSERT INTO tbl_user_daily_earn SET ?`, insertParams);
                }
            }

            // Insert step
            const insertParams = {
                user_id: userId,
                step: convert_step,
                insertdate: date // ensure consistent value
            };
            await conn.query(`INSERT INTO tbl_user_step SET ?`, insertParams);

            await conn.commit();
            conn.release();

            return { response: true, msg: lang[req.language]['text_user_bal_add'], code: '1' };

        } catch (error) {
            await conn.rollback();
            conn.release();
            console.error("Transaction error:", error);
            return { response: null, msg: lang[req.language]['text_rest_something_went_wrong'], code: '0' };
        }
    },



    total_step_n_earn: function(req,callback){
        const currentDate = moment().tz("Asia/Dhaka");
        const date = currentDate.format('YYYY-MM-DD');

        con.query(`SELECT 
            IF(u.earning != '', u.earning, 0) AS earning,
            IFNULL(SUM(sq.step), 0) AS total_step,
            (
                SELECT IFNULL(SUM(uw.amount), 0)
                FROM tbl_user_withdraw_request uw
                WHERE uw.user_id = u.id AND uw.status = 'Active'
            ) AS total_withdraw
        FROM tbl_user u
        LEFT JOIN tbl_user_step sq ON u.id = sq.user_id AND DATE('${date}') = DATE(sq.insertdate)
        WHERE u.id = '${req.user_id}'
        GROUP BY u.id;`,function(err,result){
            if(!err){
                if(result.length > 0){
                    callback(result[0], lang[req.language]['text_total_step_n_earn_found'], '1');
                }else{
                    callback(null, lang[req.language]['api_no_data'], '0');
                }
            }else{
                callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');  
            }
        });
    },

    get_admin_bank: function(req,callback){
        con.query(`SELECT bank_name , account_number , account_holder_name , iban_number , nagad , bkash , usdt , btc , eth , today_price FROM tbl_admin where id = '1';`,function(err,result){
            if(!err){
                if(result.length > 0){
                    callback(result[0], lang[req.language]['api_data_found'], '1');
                }else{
                    callback(null, lang[req.language]['api_no_data'], '0');
                }
            }else{
                callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');  
            }
        });
    },

    do_kyc: function(req,callback){
        con.query(`SELECT * FROM tbl_user_kyc where user_id = '${req.user_id}' AND status IN ('Pending', 'Active');`,function(err,result){
            if(result.length > 0){
                callback(null, lang[req.language]['text_user_kyc_already_requested'], '0');
            }else{
                var params = {
                    user_id: req.user_id,
                    fullname: req.fullname,
                    country_code: req.country_code,
                    phone: req.phone,
                    country: req.country,
                    address: req.address,
                    dob: req.dob,
                    upload_doc: req.upload_doc,
                }
                if(req.upload_doc_two){
                    params.upload_doc_two = req.upload_doc_two;
                }
                if(req.selfie){
                    params.selfie = req.selfie;
                }
                con.query('INSERT INTO tbl_user_kyc SET ?', params, function (err, result) {
                    callback(true, lang[req.language]['text_user_kyc_send_request'], '1');
                });
            }
        })
    },


    send_withdraw_request: function(req,callback){

        con.query(`SELECT earning FROM tbl_user where id = '${req.user_id}'`,function(err1,result1){
            if(!err1){
                if(result1.length > 0 && Number(result1[0]['earning']) >= Number(req.amount) && Number(req.amount) > 0){
                    var params = {
                        user_id: req.user_id,
                        amount: req.amount,
                    }
                    con.query('INSERT INTO tbl_user_withdraw_request SET ?', params, function (err, result) {
                        con.query(`UPDATE tbl_user SET earning = earning - ${req.amount} WHERE id = '${req.user_id}';`, function (err2, result2) {
                            callback(true, lang[req.language]['text_user_withdraw_send_request'], '1');
                        });
                    });
                }else{
                    callback(null, lang[req.language]['text_user_not_enough_balance'], '0');
                }
            }else{
                callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');
            }
        });

        
    },

    get_withdraw_log: function(req,callback){
        con.query(`SELECT uw.* , u.fullname , u.phone , u.email 
                FROM tbl_user_withdraw_request uw
                JOIN tbl_user u 
                ON u.id = uw.user_id
                WHERE uw.user_id = '${req.user_id}'
                ORDER BY uw.id DESC LIMIT ${req.page},${req.per_page};`,function(err,result){
            if(!err){
                if(result.length > 0){
                    callback(result, lang[req.language]['api_data_found'], '1');
                }else{
                    callback(null, lang[req.language]['api_no_data'], '0');
                }
            }else{
                callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');  
            }
        });
    },

     get_referral_log: function(req,callback){
        // LIMIT ${req.page},${req.per_page};
        con.query(`SELECT t.*
                    FROM (
                        SELECT 
                            re.amount,
                            re.per,
                            re.insertdate,
                            CONCAT('Refer to ', u.fullname) AS referral_name
                        FROM tbl_user_referral_earn re
                        JOIN tbl_user u ON u.id = re.by_user_id
                        WHERE re.user_id = '${req.user_id}'

                        UNION ALL

                        SELECT 
                            de.earn AS amount,
                            de.per,
                            de.insertdate,
                            'Steps Earning' AS referral_name
                        FROM tbl_user_daily_earn de
                        WHERE de.user_id = '${req.user_id}'

                        UNION ALL

                        SELECT 
                            ade.amount,
                            "" as per,
                            ade.insertdate,
                            'Admin Deduct' AS referral_name
                        FROM tbl_admin_deduct_earn ade
                        WHERE ade.user_id = '${req.user_id}'
                    ) AS t
                    ORDER BY t.insertdate DESC;`,function(err,result){
            if(!err){
                if(result.length > 0){
                    callback(result, lang[req.language]['api_data_found'], '1');
                }else{
                    callback(null, lang[req.language]['api_no_data'], '0');
                }
            }else{
                callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');  
            }
        });
    },

    get_user_sub: function(req,callback){
            con.query(`SELECT sq.* ,s.name as sub_name
            FROM tbl_subscription_request sq
            JOIN tbl_subscription s ON s.id = sq.subscription_id
            Where sq.user_id = '${req.user_id}' AND sq.status IN ("Active","Inactive","Reject","Expire") 
            ORDER BY sq.id DESC LIMIT ${req.page},${req.per_page};`,function(err,result){
            if(!err){
                if(result.length > 0){
                    callback(result, lang[req.language]['api_data_found'], '1');
                }else{
                    callback(null, lang[req.language]['api_no_data'], '0');
                }
            }else{
                callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');  
            }
        });
    },

    get_user_step: function(req,callback){
            con.query(`SELECT sum(step) as daily_step , date(insertdate) as date FROM tbl_user_step where user_id = '${req.user_id}' group by DATE(insertdate) order by insertdate DESC LIMIT ${req.page},${req.per_page};`,function(err,result){
            if(!err){
                if(result.length > 0){
                    callback(result, lang[req.language]['api_data_found'], '1');
                }else{
                    callback(null, lang[req.language]['api_no_data'], '0');
                }
            }else{
                callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');  
            }
        });
    },

    get_sub_by_amount: function(req,callback){
        con.query(`SELECT * FROM tbl_subscription where status = 'Active' AND ${req.amount} BETWEEN price and price_end order by id desc limit 1;`,function(err,result){
        if(!err){
            if(result.length > 0){
                const per = result[0].percentage;
                const daily_earn = ( Number(req.amount) * Number(per) ) / 100;
                result[0].daily_earn = daily_earn;
                callback(result[0], lang[req.language]['api_data_found'], '1');
            }else{
                callback(null, lang[req.language]['text_rest_not_valid_subcription_amount'], '0');
            }
        }else{
            callback(null, lang[req.language]['text_rest_something_went_wrong'], '0');  
        }
    });
}


}
module.exports = User;