// npm install bcrypt
const bcrypt = require('bcrypt');
const hash = '$2b$10$TvRxXU7OPQy1PfUZ32r8quNNvATbwGGzpXDM5xjdFW8M55mDKTdie';
bcrypt.compare('admin123', hash).then(console.log).catch(console.error);
// deve imprimir: true
