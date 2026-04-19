var express = require('express');
var bodyParser = require('body-parser');
var cookieParser = require('cookie-parser');
var path = require('path');

var api_doc = require('./modules/v1/Api_document/route');
var common = require('./config/common');
var lang = require('./language/en.json');
var route_v1 = require('./modules/v1/route');
var general = require('./modules/v1/General/general_model');

app = express();

// configure app to use bodyParser()
app.use(bodyParser.text());
app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: false }));
app.use(cookieParser());
app.use(express.static(path.join(__dirname, 'assets')));

// User api routing
app.use('/api/v1/api_document/',api_doc);
app.use('/api/v1',route_v1);

// CRON or JOB SCHEDULER (RUN IN EVERY GIVEN TIME)
 /*┌────────────── second (optional)  0-59
 │ ┌──────────── minute             0-59
 │ │ ┌────────── hour               0-23
 │ │ │ ┌──────── day of month       1-31
 │ │ │ │ ┌────── month              1-12 or name
 │ │ │ │ │ ┌──── day of week        0-7 or name (0 or 7 are sunday)
 * * * * * *    */
var cron = require('node-cron');
//  Cron call every minute
 cron.schedule('0 0 * * *', () => {
	general.check_sub(function(status){
		// console.log(status)
	});
 });
 

var port = 8088;
try {
	var server = app.listen(port);
	console.log("Server connected with port: " + port);
}	
catch (err) {
  	console.log("Failed to start server" + err);
}