const mysql = require('mysql');

const connection = mysql.createConnection({
  host: 'localhost',
  user: 'root',
  password: '', // use your password
  database: 'dental_db'
});

connection.connect(err => {
  if (err) throw err;
  console.log('MySQL connected...');
});

module.exports = connection;