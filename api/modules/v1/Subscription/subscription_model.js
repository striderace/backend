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

var Subscription = {

    /*
    * Get subscription details
    */
    get_subscription: function (req,callback) {

        con.query(`SELECT * FROM tbl_subscription where status = 'Active'`, function (error, result) {
            if (error) {
                callback(null, error.sqlMessage, '0')
            }
            else {
                if (result.length <= 0)
                    callback(null, lang['en']['text_subcription_nofound'], '0');
                else {
                    callback(result, lang['en']['text_subcription_found'], '1');
                }
            }
        });
    },


    /*
    * Add subscription details
    */
    add_subscription: function (req, callback) {

        con.query(`SELECT id FROM tbl_subscription_request where user_id = '${req.user_id}' AND status = 'Pending'`,function(sub_err,sub_result){
            if(sub_result.length > 0){
                callback(null, lang['en']['text_not_add_subcription_request'], '0');
            }else{
                // Get current date in Asia/Kolkata timezone
                const currentDate = moment().tz("Asia/Dhaka");

                // Get end date after 1 year
                const endDate = currentDate.clone().add(1, 'year');

                con.query(`SELECT * FROM tbl_subscription where id = "${req.subscription_id}" limit 1`,function(err1,result1){
                    if(result1.length > 0){

                        var params = {
                            user_id: req.user_id,
                            subscription_id: req.subscription_id,
                            image: req.image,
                            per: result1[0].percentage,
                            bal: req.amount,
                            start_date: currentDate.format("YYYY-MM-DD"),
                            end_date: endDate.format("YYYY-MM-DD"),
                        }


                        con.query('INSERT INTO tbl_subscription_request SET ?', params, function (err, result) {
                            callback(true, lang[req.language]['text_subcription_send_request'], '1');
                        });
                    }else{
                        callback(null, lang['en']['text_subcription_nofound'], '0');
                    }
                });
            }
        });
    },


   

}
module.exports = Subscription;