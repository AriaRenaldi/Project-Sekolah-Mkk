// server/api/auth/login.post.js
export default defineEventHandler(async (event) => {
  console.log('🎯 Login API called')
  
  try {
    const body = await readBody(event)
    
    console.log('📨 Login request body:', JSON.stringify(body))

    const { email, password, level } = body

    // Validasi input
    if (!email || !password || !level) {
      console.log('❌ Validation failed - missing fields')
      return {
        success: false,
        message: 'Email, password, dan role harus diisi'
      }
    }

    console.log('🔍 Checking credentials for:', { email, level })

    // Data untuk testing - PASTIKAN DATA INI SESUAI
    const validUsers = [
      {
        id: 1,
        email: 'admin@example.com',
        password: 'password123',
        level: 'super_admin',
        username: 'admin',
        name: 'Super Admin'
      },
      {
        id: 2,
        email: 'kasir@example.com',
        password: 'password123',
        level: 'kasir',
        username: 'kasir',
        name: 'Kasir'
      },
      {
        id: 3,
        email: 'aria@gmail.com',
        password: '123456',
        level: 'super_admin',
        username: 'aria',
        name: 'Aria Renaldi'
      }
    ]

    console.log('📊 Available users:', validUsers.map(u => ({ email: u.email, level: u.level })))

    const foundUser = validUsers.find(u => {
      const match = u.email === email && u.password === password && u.level === level
      console.log(`🔍 Checking user ${u.email}:`, {
        emailMatch: u.email === email,
        passwordMatch: u.password === password,
        levelMatch: u.level === level,
        overallMatch: match
      })
      return match
    })

    console.log('👤 Final user found:', foundUser)

    if (foundUser) {
      // Hapus password dari response
      const { password: _, ...userWithoutPassword } = foundUser
      
      const response = {
        success: true,
        token: 'token-' + foundUser.id + '-' + Date.now(),
        user: userWithoutPassword
      }
      
      console.log('✅ Login successful, returning:', response)
      return response
    } else {
      console.log('❌ No matching user found')
      return {
        success: false,
        message: 'Email, password, atau role tidak valid. Pastikan semua sesuai.'
      }
    }

  } catch (error) {
    console.error('💥 Login API error:', error)
    
    return {
      success: false,
      message: 'Terjadi kesalahan server: ' + error.message
    }
  }
})