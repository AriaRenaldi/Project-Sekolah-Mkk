// server/api/auth/register.post.js
import { getConnection } from '~/server/utils/database'

export default defineEventHandler(async (event) => {
  let connection
  try {
    const body = await readBody(event)
    
    console.log('📨 Registration request received:', body)

    const { username, email, password, level } = body

    // Validasi input
    if (!username || !email || !password || !level) {
      return {
        success: false,
        message: 'Semua field harus diisi'
      }
    }

    if (password.length < 6) {
      return {
        success: false, 
        message: 'Password harus minimal 6 karakter'
      }
    }

    // Koneksi ke database
    connection = await getConnection()

    // Cek apakah email sudah terdaftar
    const [existingUsers] = await connection.execute(
      'SELECT id FROM admin WHERE email = ?',
      [email]
    )

    if (existingUsers.length > 0) {
      return {
        success: false,
        message: 'Email sudah terdaftar'
      }
    }

    // Cek apakah username sudah terdaftar
    const [existingUsernames] = await connection.execute(
      'SELECT id FROM admin WHERE username = ?',
      [username]
    )

    if (existingUsernames.length > 0) {
      return {
        success: false,
        message: 'Username sudah terdaftar'
      }
    }

    // Insert user baru ke database
    const [result] = await connection.execute(
      'INSERT INTO admin (username, email, password, level, gambar) VALUES (?, ?, ?, ?, ?)',
      [username, email, password, level, null] // Password disimpan plaintext untuk testing
    )

    console.log('✅ User inserted, ID:', result.insertId)

    // Ambil data user yang baru dibuat
    const [newUsers] = await connection.execute(
      'SELECT id, username, email, level, gambar FROM admin WHERE id = ?',
      [result.insertId]
    )

    const newUser = newUsers[0]

    return {
      success: true,
      message: 'Registrasi berhasil! Silakan login.',
      user: newUser
    }

  } catch (error) {
    console.error('❌ Registration API error:', error)
    
    return {
      success: false,
      message: 'Terjadi kesalahan server: ' + error.message
    }
  } finally {
    if (connection) {
      await connection.end()
    }
  }
})