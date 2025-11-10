// npm install bcrypt
const bcrypt = require('bcrypt');
const hash = '$2b$10$jrqhC6DNfQc.voBqaCiDfeGP/VlhN3DomiLsbzCahlYWUzn0gZIIi';
bcrypt.compare('cliente123', hash).then(console.log).catch(console.error);
// deve imprimir: true
