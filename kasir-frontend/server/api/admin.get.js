// server/api/admin.get.js
import { getConnection } from '~/server/utils/database'

export default defineEventHandler(async (event) => {
  let connection
  try {
    connection = await getConnection()

    const [rows] = await connection.execute(
      'SELECT id, email, username, gambar, level FROM admin'
    )

    return {
      success: true,
      data: rows
    }

  } catch (error) {
    console.error('Get admin error:', error)
    throw createError({
      statusCode: 500,
      statusMessage: 'Gagal mengambil data admin'
    })
  } finally {
    if (connection) {
      await connection.end()
    }
  }
})