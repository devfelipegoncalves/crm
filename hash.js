// npm install bcrypt
const bcrypt = require('bcrypt');
const hash = '$2b$10$n3ArQb/GJLAySNuNx9QoberJw2Mkqv/MPfdC4NwhjiFpnEZSn7sMS';
bcrypt.compare('admin123', hash).then(console.log).catch(console.error);
// deve imprimir: true
