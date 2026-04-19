var mysql = require('mysql2');

var pool  = mysql.createPool({
//   host            : 'localhost',
//   user            : 'root',
//   password        : '',
//   database        : 'walk_n_earn',
  host            : 'database-1.cpg6seusiu90.ap-south-1.rds.amazonaws.com',
  user            : 'admin',
  password        : 'Walkearn123',
  database        : 'walk_n_earn',
  connectionLimit : 3,
  waitForConnections: true,
  dateStrings     : true
});

pool.getConnection((err, connection) => {
    if (err) {
        if (err.code === 'PROTOCOL_CONNECTION_LOST') {
            console.error('Database connection was closed.')
        }
        if (err.code === 'ER_CON_COUNT_ERROR') {
            console.error('Database has too many connections.')
        }
        if (err.code === 'ECONNREFUSED') {
            console.error('Database connection was refused.')
        }
    }   
    if (connection) 
    	connection.release()    
    return;
})

module.exports = pool;