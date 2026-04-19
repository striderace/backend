var con = require('./database');
var globals = require('./constants');
var cryptoLib = require('cryptlib');
var shaKey = cryptoLib.getHashSha256(globals.key, 32); // This line is not needed on Android or iOS. Its already built into CryptLib.m and CryptLib.java
var randomstring = require("randomstring");
var dateFormat = require('dateformat');
var asyncLoop = require('node-async-loop');

var lang = require('./language');

const admin = require('firebase-admin');
const serviceAccount = require('./decisive-apogee-460016-j1-firebase-adminsdk-fbsvc-d98c177d40.json');


admin.initializeApp({
    credential: admin.credential.cert(serviceAccount),
});


class Common {

    /*
    * Validate user login token
    */
    validate_token(req,res,callback) {
        // console.log(req.headers);
        req.language = (req.headers['accept-language'] != undefined) ? req.headers['accept-language'] : 'en';

        req.timezone = (req.headers['timezone'] != undefined) ? req.headers['timezone'] : 'Asia/Kolkata';

        req.currency = (req.headers['currency'] != undefined) ? req.headers['currency'] : 'USD';

        var path_data = req.path.split("/");

        var method = new Array ("login","signup","get_keys_list","send_otp","send_email","forgot_password","send_notification","check_duplication","check_duplicate_for_edit","check_duplication_for_forgot","check_referral_reward","get_encryption","get_decryption");
        /*Decryption api-key*/
        try {
            var api_key = cryptoLib.decrypt(req.headers['api-key'], shaKey, globals.iv);
            
            /*Force updates for v1 version app*/
            
            if (api_key == globals.api_key) {
                if (method.indexOf(path_data[2]) === -1) {
                    if (req.headers['token']) {
                        con.query("SELECT ud.* FROM tbl_user_device ud JOIN tbl_user u ON ud.user_id = u.id WHERE token = '" + cryptoLib.decrypt(req.headers['token'], shaKey, globals.iv) + "' AND token != '' LIMIT 1", function (err, result) {
                            if (result == '' && result.length <= 0){
                                response_data = {
                                    code: '-1',
                                    message: lang[req.language]['text_rest_tokeninvalid'],
                                };
                                commonObj.encryption(response_data, function(response){
                                    res.status(401);
                                    res.json(response);
                                });
                            }
                            else {
                                
                                req.user_id = result[0].user_id;
                                callback();
                                
                            }
                        });
                    }
                    else{
                        var response_data = {
                            code: '-1',
                            message: lang[req.language]['text_rest_tokeninvalid'],
                        };
                        commonObj.encryption(response_data, function(response){
                            res.status(401);
                            res.json(response);
                        });
                    }
                }
                else
                {
                    if (req.headers['token']) {
                        con.query("SELECT * FROM tbl_user_device WHERE token = '"+cryptoLib.decrypt(req.headers['token'],shaKey,globals.iv)+"' ", function (err, result) {
                            if (result == '' && result.length <= 0){
                                response_data = {
                                    code: '-1',
                                    message: lang[req.language]['text_rest_tokeninvalid'],
                                };
                                commonObj.encryption(response_data, function(response){
                                    res.status(401);
                                    res.json(response);
                                });
                            }
                            else {
                                req.user_id = result[0].user_id;
                                callback();
                            }
                        });
                    }
                    else
                        callback();
                }
            }//end if
            else{
                response_data = {
                    code: '-1',
                    message: lang[req.language]['text_rest_invalid_api_key'],
                };
                commonObj.encryption(response_data, function(response){
                    res.status(401);
                    res.json(response);
                });
            }
        } catch (err) {
            
            response_data = {
                code: '0',
                message: err,
            };
            commonObj.encryption(response_data, function(response){
                res.status(200);
                res.json(response);
            });
        }
    }

    /*
    * Request decryption
    */
    decryption(req,callback){
        try{
            var request = JSON.parse(cryptoLib.decrypt(req, shaKey, globals.iv));
            callback(request);
        }
        catch (err) {
            callback([]);
        }
    }

    /*
    * Request encryption
    */
    encryption(req,callback){
        var response = cryptoLib.encrypt(JSON.stringify(req), shaKey, globals.iv);
        callback(response);       
    }

    tokenEncryption(req,callback){
        var response = cryptoLib.encrypt(req, shaKey, globals.iv);
        callback(response);       
    }

    /*
    * Delete user token
    */
    delete_user_token(user_id){
        con.query("UPDATE tbl_user_device SET ? WHERE user_id = '"+user_id+"'",{"token":"","device_id":""});
    }

    /*
    * Get device tbl_user_device
    */
    get_device(user_id,callback){
        con.query("SELECT * FROM tbl_user_device WHERE user_id = "+user_id, function (error, result) {
            if (error) {
                callback(null, error.sqlMessage, '0')
            }
            else
            {
                callback(result[0]);
            }
        });
    }

    /*
    * add device tbl_user_device
    */
   
    add_device(user_id,params,callback){
        /*Generate token*/
        var token = Math.round((new Date()).getTime() / 100) + user_id + randomstring.generate(24);
        var device_params = {
            user_id: user_id,
            token: token,
            language: params.language,
            timezone: (params.timezone != undefined) ? params.timezone : '',
            currency: (params.currency != undefined) ? params.currency : '',
            device_id: (params.device_id != undefined) ? params.device_id : '',
            device_type: (params.device_type != undefined) ? params.device_type : '',
            uuid: (params.uuid != undefined) ? params.uuid : '',
            os_version: (params.os_version != undefined) ? params.os_version : '',
            app_version: (params.app_version != undefined) ? params.app_version : '',
            version_name: (params.version_name != undefined) ? params.version_name : '',
            device_name: (params.device_name != undefined) ? params.device_name : '',
            model_name: (params.model_name != undefined) ? params.model_name : '',
            ip: (params.ip != undefined) ? params.ip : '',
        };
        con.query('INSERT tbl_user_device SET ? ', device_params, function(err, result, fields) {
            callback(token);
        });
    }

    /*Update Device Info*/
    update_device(user_id,params,callback){
        /*Generate token*/
        var token = Math.round((new Date()).getTime() / 100) + user_id + randomstring.generate(24);
        var device_params = {
            language: params.language,
            timezone: (params.timezone != undefined) ? params.timezone : '',
            currency: (params.currency != undefined) ? params.currency : '',
            device_id: (params.device_id != undefined) ? params.device_id : '',
            device_type: (params.device_type != undefined) ? params.device_type : '',
            uuid: (params.uuid != undefined) ? params.uuid : '',
            os_version: (params.os_version != undefined) ? params.os_version : '',
            app_version: (params.app_version != undefined) ? params.app_version : '',
            version_name: (params.version_name != undefined) ? params.version_name : '',
            device_name: (params.device_name != undefined) ? params.device_name : '',
            model_name: (params.model_name != undefined) ? params.model_name : '',
            ip: (params.ip != undefined) ? params.ip : '',
        };
        if(params.request_type != undefined && params.request_type == "Login")
            device_params.token = token;
        con.query("UPDATE tbl_user_device SET ? WHERE user_id = '" + user_id + "'", device_params, function(err, result, fields) {
            callback(token, lang[params.language]['text_updatedevice_success'], '1');
        });
    }

    /*Change language*/
    change_language(family_id,user_type,req,callback){
        var params = {
            language: req.language
        };
        con.query("UPDATE tbl_user_device SET ? WHERE user_id = '" + req.user_id + "' AND user_type = '"+user_type+"'", params, function(err, result, fields) {
            if (!err) {
                callback(result[0], lang[req.language]['text_change_language_success'], '1');
            } else {
                callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
            }
        });
    }
    
    /* 
     * Get keys list
    */
    get_keys_list(req, callback) {
        var google_keys = { google_key_android: globals.google_key_android, google_key_ios: globals.google_key_ios, google_key_browser: globals.google_key_browser , version_name: "1.0.1" , version_code : 2 }
        var aws_keys = { aws_access_key_id: globals.aws_access_key_id, aws_secret_key_id: globals.aws_secret_key_id, aws_bucket_name: globals.aws_bucket_name, aws_region: globals.aws_region, aws_bucket_path: globals.upload_url , aws_ios_bucket_path: globals.ios_upload_url }

        callback({ google_keys: google_keys, aws_keys: aws_keys }, lang[req.language]['text_keys_list_found'], '1');

    }

    /*
    * Set comaseparated imaages in arrray
    */
     comaseparated_image_to_array(photo_images,folder_name,callback){
        var photo_images_path = [];
        if(photo_images != ''){
            var photo_images_array = photo_images.split(",");
            var i;
            for(i=0;i<photo_images_array.length; i++) {
                photo_images_path[i] = {'image':globals.upload_url+folder_name+'/'+photo_images_array[i]};
            }
        }
        callback(photo_images_path);  
    }

    /* Check is MTB user */
    is_mtb_user(req,callback){
        var phone = req.phone;
        var phone_with_plus = phone.startsWith("+");
        if(phone_with_plus == false)
        {
            phone = "+"+parseInt(phone)
        }
        var select = "SELECT id, full_name, IF(profile_image != '', CONCAT('"+globals.upload_url+'user/'+"',profile_image),'profile_image') as profile_image, user_type FROM tbl_user WHERE status != 'Deleted' AND (phone = '" + parseInt(req.phone) + "' OR CONCAT(TRIM(country_code), '', TRIM(phone)) = '" + phone + "')";
        con.query(select, function(err, result, fields) {
            if (!err) {
                if(result.length > 0){
                    callback(result[0]);
                    return;
                } else {
                    callback(null);
                    return;
                }
            } else {
                callback(null);
                return;
            }
           
        });
    }
    
    /*
    * Get tbl_settings
    */
    get_all_settings(callback){
        con.query("SELECT attribute_name, attribute_value FROM tbl_settings", function (error, result) {
            if (error) {
                callback(null, error.sqlMessage)
            }
            else
            {
                if(result.length > 0)
                {
                    var setting_data = {};
                    var row = 0;
                    asyncLoop(result, function (item, next)
                    { 
                        setting_data[item.attribute_name] = item.attribute_value;
                        row++;
                        next();
                    }, function ()
                    {
                        callback(setting_data);
                    });
                }
                else
                    callback(result);
            }
        });
    }

    /*
    * Get owner wise MTB share
    */
    get_owner_wise_mtb_share(id, callback){
        con.query("SELECT property_mtb_share, yacht_mtb_share, trip_mtb_share FROM tbl_user WHERE id = '"+id+"'", function (error, result) {
            if (error) {
                callback(null, error.sqlMessage)
            }
            else
            {
                callback(result[0]);
            }
        });
    }

     /*
    * Insert 
    */
     insert(tbl,params,callback){
        con.query('INSERT INTO '+tbl+' SET ?', params, function(err, result, fields) {
            if (!err) {
                callback(result.insertId);    
            } else {
                callback(null, lang['en']['text_rest_mysql_query_error'], '0');
            }
        });
    }

    /*
    * Update 
    */
    update(tbl,where,params,callback){
        con.query("UPDATE " + tbl + " SET ? WHERE "+where, params, function(err, result, fields) {
            if (!err) {
                callback(true);    
            } else {
                callback(null, lang['en']['text_rest_mysql_query_error'], '0');
            }
        });
    }
    
    /*
    * Delete 
    */
    delete(tbl,where,callback){
        con.query("DELETE FROM "+tbl+" WHERE "+where, function(err, result, fields) {
            if (!err) {
                callback(true);    
            } else {
                callback(null, lang['en']['text_rest_mysql_query_error'], '0');
            }
        });
    }

    /* Get dates from month and year*/
    get_dates_from_month_year(month,year){
        var daysInMonth = new Date(year, month, 0).getDate();  
        var i;
        var dates = [];
        var day = 1;
        var weekdays = new Array(7);
        weekdays[0] = "Sunday";
        weekdays[1] = "Monday";
        weekdays[2] = "Tuesday";
        weekdays[3] = "Wednesday";
        weekdays[4] = "Thursday";
        weekdays[5] = "Friday";
        weekdays[6] = "Saturday";
        for(i=0;i<daysInMonth; i++) {
            var date = year+"-"+month+"-"+day;
            date = dateFormat(date.toLocaleString(),'yyyy-mm-dd');
            var dayname = weekdays[new Date(date).getDay()];
            dates[i] = {'date':date,'day':dayname};
            day++;
        }
        return dates;
    }

    
    getWeeksStartAndEndInMonth(m, y, day, callback) {
      var daynumber = new Date( m +'/01/'+ y ).getDay();
      if(day == "Monday"){
        switch(daynumber) {
            case 0:
                var day_no = 2;
              break;
            case 1:
                var day_no = 9;
              break;
            case 2:
                var day_no = 9;
              break;
            case 3:
                var day_no = 9;
              break;
            case 4:
                var day_no = 9;
              break;
            case 5:
                var day_no = 9;
              break;
            case 6:
                var day_no = 9;
              break;
            default:
                var day_no = 9;
          }
          
      } else {
        switch(daynumber) {
            case 0:
                var day_no = 1;
              break;
            case 1:
                var day_no = 8;
              break;
            case 2:
                var day_no = 8;
              break;
            case 3:
                var day_no = 8;
              break;
            case 4:
                var day_no = 8;
              break;
            case 5:
                var day_no = 8;
              break;
            case 6:
                var day_no = 8;
              break;
            default:
                var day_no = 8;
          }
      }
      var dates = [];
        var days = new Date( y,m,0 ).getDate();
        var start = [ day_no - (new Date( m +'/01/'+ y ).getDay()) ];
        var start_date = y+"-"+m+"-"+start;
        start_date = dateFormat(start_date.toLocaleString(),'yyyy-mm-dd');
        var end_date = new Date(start_date);
            end_date.setDate(end_date.getDate() + 6);
            end_date = dateFormat(end_date.toLocaleString(),'yyyy-mm-dd');
            dates[0] = {'start_date':start_date,'end_date':end_date};
        var j = 1;
        for ( var i = start[0] + 7; i < days; i += 7 ) {
            var start_date = y+"-"+m+"-"+i;
            start_date = dateFormat(start_date.toLocaleString(),'yyyy-mm-dd');
            var end_date = new Date(start_date);
                end_date.setDate(end_date.getDate() + 6);
                end_date = dateFormat(end_date.toLocaleString(),'yyyy-mm-dd');
                dates[j] = {'start_date':start_date,'end_date':end_date};
                j++;
        }
        callback(dates);
    }

    /*
    * Get info
    */
    get_info(req, callback) {
        switch (req.reference_type) {
            case 'User':
                con.query("SELECT id, CONCAT(first_name,' ',last_name) as full_name, email, country_code, phone, IF(profile_image != '', CONCAT('" + globals.upload_url + 'user/' + "',profile_image),'profile_image') as profile_image FROM tbl_user WHERE id = " + req.reference_id, function (error, user) {
                    var res = (user != undefined) ? user[0] : {};
                    callback(res);
                });
                break;

                case 'Rating':
                con.query(`SELECT CONCAT(u.first_name,' ',u.last_name) as username , p.property_name , pr.rating , pr.comment , p.property_owner_id , pr.property_id
                FROM tbl_property_rating pr
                JOIN tbl_user u
                ON u.id = pr.user_id
                JOIN tbl_property p
                ON p.id = pr.property_id
                WHERE pr.id = '${req.reference_id}';`, function (error, review) {
                    var res = (review != undefined) ? review[0] : {};
                    callback(res);
                });
                break;


                case 'Booking_customer':
                con.query(`SELECT b.user_id as customer_id , p.property_name , p.property_owner_id , ud.language as owner_lang
                FROM tbl_booking b
                JOIN tbl_property p
                ON p.id = b.property_id
                JOIN tbl_user_device ud
                ON ud.user_id = p.property_owner_id
                WHERE b.id = '${req.reference_id}'`, function (error, booking_customer) {
                    var res = (booking_customer != undefined) ? booking_customer[0] : {};
                    callback(res);
                });
                break;



            default:
                callback(null);
        }
    }

     /*
    * Send mail
    */
    //  send_mail(to, subject, message, callback){
    //     var fs = require('fs');
    //     var nodemailer = require('nodemailer');

    //     // var transporter = nodemailer.createTransport({
    //     //     host:  'smtp.gmail.com',  // 'smtpout.secureserver.net',
    //     //     port: 465,
    //     //     secure: true, //'ssl', // true for 465, false for other ports
    //     //     auth: {
    //     //         user: globals.smpt_email, // generated ethereal user
    //     //         pass: globals.smtp_password // generated ethereal password
    //     //     }
    //     // });

    //     var transporter = nodemailer.createTransport({
    //         host: "smtp.gmail.com",
    //         port: 465,
    //         secure: true,
    //         auth: {
    //             user: globals.smpt_email,
    //             pass: globals.smtp_password
    //         },
    //         // pool: true,              // use pooled connections
    //         maxConnections: 5,
    //         maxMessages: 100
    //     });


    //     // setup email data with unicode symbols
    //     var mailOptions = {
    //         from: globals.smpt_email, // sender address
    //         to: to, // list of receivers
    //         subject: subject, // Subject line
    //         text: "This is the plain text fallback",
    //         html: message // html body
    //     };
    //     console.log('mailOptions', mailOptions)
    //     // send mail with defined transport object
    //     transporter.sendMail(mailOptions, (error, info) => {
    //         if (error) {
    //             console.log(error)
    //             callback(null, error);
    //         }else{
    //             console.log('email success');   
                
    //             callback(true);
    //         }
    //     });
    // }
     send_mail(to, subject, message,otp, callback){
        var fs = require('fs');
        var nodemailer = require('nodemailer');

        
        var transporter = nodemailer.createTransport({
            service: 'gmail',
            auth: {
                user: globals.smpt_email,
                pass: globals.smtp_password
            }
        });


        // setup email data with unicode symbols
        var mailOptions = {
            from: globals.smpt_email, // sender address
            to: to, // list of receivers
            subject: subject, // Subject line
            text: `Welcome to Global Business Partners LLP! 🚀 To complete your account creation, kindly verify using this OTP: ${otp}`,
            // html: message // html body
        };
        console.log('mailOptions', mailOptions)
        // send mail with defined transport object
        transporter.sendMail(mailOptions, (error, info) => {
            if (error) {
                console.log(error)
                callback(null, error);
            }else{
                console.log('email success');   
                
                callback(true);
            }
        });
    }

    /*
    * Number of days between two days
    */
    diffDays(d1, d2,callback)
    {
      var ndays;
      var tv1 = new Date(d1.valueOf());  // msec since 1970
      var tv2 = new Date(d2.valueOf());

      ndays = (tv2 - tv1) / 1000 / 86400;
      ndays = Math.round(ndays - 0.5);
      var days = ndays;
      callback(days);
    }

     /*
   * Send push notification
   */
     send_push_notification(params) {
        // console.log(params)
        con.query("SELECT user_id, device_id, device_type FROM tbl_user_device WHERE user_id = '" + params.user_id + "' AND token != ''", function (error, device_data) {
            if (error) {
                console.log('While Sending Push:', error.sqlMessage)
            } else {
                //Add notification
                if (params.add_notification == 'Yes') {
                    //Delete old message for the same order
                    commonObj.delete_notification(params.notification, function (delete_result) {
                        //Add notification
                        commonObj.add_notification(params.notification, function (insert_id) { });
                    });
                }

                if (device_data.length > 0) {
                    if (device_data[0].device_type == 'I') {
                        // console.log("ios");
                        // if ((params.notification.notification_type == 'new_order_request') || (params.notification.notification_type == 'accept_new_order_request') || (params.notification.notification_type == 'new_delivery_order_request')) {
                        //     params.push_data['sound'] = 'SOSSound.mp3';
                        // }
                        // else {
                            if (params.push_data['sound'] == undefined) {

                                params.push_data['sound'] = 'default';
                            } else {
                                params.push_data
                            }
                        // }
                        // commonObj.send_push(device_data[0].device_id, params.push_data);
                        commonObj.send_noti(device_data[0].device_id, params.push_data);
                    }
                    else {
                        // if (params.push_data['sound'] == undefined) {

                        //     params.push_data['sound'] = 'default';
                        // } else {
                            params.push_data
                        // }
                        // console.log("android");
                        // commonObj.send_push(device_data[0].device_id, params.push_data);
                        commonObj.send_noti(device_data[0].device_id, params.push_data);
                    }
                }
            }
        });
    }

    /*
   * Add tbl_notification
   */
    add_notification(params, callback) {
        var query = con.query('INSERT INTO tbl_notification SET ?', params, function (error, results, fields) {
            if (error) {
                callback(null, error.sqlMessage)
            } else {
                callback(results.insertId);
            }
        });
    }

    /*
    * Delete tbl_notification
    */
    delete_notification(params, callback) {
        con.query("DELETE FROM tbl_notification WHERE reference_id = '" + params.reference_id + "' AND receiver_id = '" + params.receiver_id + "' AND notification_type = '" + params.notification_type + "'", function (error, result) {
            if (error) {
                callback(null, error.sqlMessage);
            } else {
                callback(result.affectedRows);
            }
        });
    }


    // send_push(registrationIds, data) {

    //     const settings = {
    //         fcm: {
    //             serviceAccountKey: require(globals.json_file_local),
    //         },
    //     };
    
    //     const PushNotifications = require('node-pushnotifications');
    //     const push = new PushNotifications(settings);
    //     console.log("Registration IDs ---", registrationIds);
    
    //     push.send(registrationIds, data, (err, result) => {
    //       if (err) {
    //         console.error("Push notification error ---", err);
    //         // cb(false);
    //       } else {
    //         console.log("Push notification result ----", result);
    //         console.log("Push notification msg ----", result[0].message);
    //         // cb(true);
    //       }
    //     });
    // }

    async send_noti(registrationIds,data){
        try{
            const message = {
                token:registrationIds,
                notification: {
                    title: data.alert.title,
                    body: data.alert.body,
                },
                apns: {
                    payload: {
                        aps: {
                            sound: "default",
                        },
                    },
                },
            };
    
            const response = await admin.messaging().send(message);
            console.log('response noti-> ',response);
            return;
            // callback(response);
            
        }catch(e){
            console.log("Error sending notification",e);
            return;
        }
    }

    /*
    * Send SMS
    */
    send_sms(params,callback){
        var twilio = require('twilio');
        var client = new twilio(globals.twilioAccountSid, globals.authToken);
        client.messages.create({
            body: params.message,
            to: params.country_code+params.phone,  // Text this number
            from: globals.from_no // From a valid Twilio number
        }, function(error, message) {
            console.log(error)
            if (!error) {
                callback(1)
            } else {
                callback(0)
            }
        });   
    }

    /**
     * Function to generate random otp
     * 14-06-2021
     */
    randomOtpGenerator(callback) {
        var otp = Math.floor(1000 + Math.random() * 9000);
        // var otp = 1234;
        callback(otp)
    }
    
}

var commonObj = new Common;
module.exports = new Common;