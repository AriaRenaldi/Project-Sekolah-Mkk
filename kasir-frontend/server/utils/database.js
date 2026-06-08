// server/utils/database.js
import mysql from 'mysql2/promise'

export const getConnection = async () => {
  try {
    const connection = await mysql.createConnection({
      host: 'localhost',
      user: 'root', // ganti dengan username MySQL Anda
      password: '', // ganti dengan password MySQL Anda
      database: 'kasir'
    })
    return connection
  } catch (error) {
    console.error('Database connection error:', error)
    throw error
  }
}