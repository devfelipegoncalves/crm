#!/usr/bin/env node
// generate_hash.js - gera um hash bcrypt a partir de uma senha
// Uso:
//   node generate_hash.js [senha] [rounds]
// Se a senha não for fornecida como argumento, será solicitado via prompt (visível).

function loadBcrypt() {
  try {
    return require('bcrypt');
  } catch (e) {
    try {
      return require('bcryptjs');
    } catch (e2) {
      console.error('Nenhum pacote bcrypt encontrado. Instale com: npm install bcrypt  (ou npm install bcryptjs)');
      process.exit(1);
    }
  }
}

const bcrypt = loadBcrypt();
const argv = process.argv.slice(2);
const passwordArg = argv[0];
const roundsArg = argv[1];

function prompt(question) {
  return new Promise((resolve) => {
    const rl = require('readline').createInterface({ input: process.stdin, output: process.stdout });
    rl.question(question, (ans) => { rl.close(); resolve(ans); });
  });
}

(async () => {
  const password = passwordArg || (await prompt('Senha (visível): '));
  if (!password) {
    console.error('Senha é obrigatória.');
    process.exit(1);
  }
  const rounds = roundsArg ? parseInt(roundsArg, 10) : 10;
  try {
    let hash;
    // Usar hashSync quando disponível para simplicidade em CLI
    if (typeof bcrypt.hashSync === 'function') {
      hash = bcrypt.hashSync(password, rounds);
    } else {
      // fallback assíncrono (usa callback API)
      hash = await new Promise((res, rej) => bcrypt.hash(password, rounds, (err, h) => err ? rej(err) : res(h)));
    }
    console.log(hash);
  } catch (err) {
    console.error('Erro ao gerar hash:', err && err.message ? err.message : err);
    process.exit(1);
  }
})();
