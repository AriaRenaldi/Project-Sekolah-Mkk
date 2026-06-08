/**
 * Composable untuk debugging API dan Form Data
 * Membantu troubleshooting masalah request/response
 */

export const useDebug = () => {
  // Log FormData entries dengan detail lengkap
  const debugFormData = (formData, label = 'FormData') => {
    const entries = {}
    try {
      for (let [key, value] of formData.entries()) {
        if (value instanceof File) {
          entries[key] = {
            type: 'File',
            name: value.name,
            size: `${(value.size / 1024).toFixed(2)} KB`,
            mimeType: value.type,
            lastModified: new Date(value.lastModified).toISOString()
          }
        } else {
          entries[key] = value
        }
      }
    } catch (e) {
      entries['error'] = 'Failed to read FormData entries'
    }
    
    console.group(`📋 ${label}`)
    console.table(entries)
    console.log('Raw entries:', entries)
    console.groupEnd()
    
    return entries
  }

  // Log API request dengan detail lengkap
  const debugRequest = (config) => {
    console.group('📤 API Request')
    console.log('URL:', config.url)
    console.log('Method:', config.method)
    console.log('Headers:', config.headers)
    if (config.body instanceof FormData) {
      debugFormData(config.body, 'Request FormData')
    } else if (config.body) {
      console.log('Body:', config.body)
    }
    console.groupEnd()
  }

  // Log API response dengan detail lengkap
  const debugResponse = (response, label = 'API Response') => {
    console.group(`✅ ${label}`)
    console.log('Status:', response.status)
    console.log('Headers:', response.headers)
    console.log('Data:', response)
    console.groupEnd()
  }

  // Log API error dengan detail lengkap
  const debugError = (error, context = 'API Error') => {
    console.group(`❌ ${context}`)
    console.error('Status Code:', error.statusCode || error.status)
    console.error('Message:', error.message)
    console.error('Response Data:', error.data)
    console.error('Cause:', error.cause)
    if (error.stack) {
      console.error('Stack:', error.stack.split('\n').slice(0, 5).join('\n'))
    }
    console.groupEnd()
  }

  // Log form validation
  const debugFormValidation = (formData, rules = {}) => {
    console.group('📝 Form Validation')
    
    Object.keys(rules).forEach(field => {
      const value = formData[field]
      const rule = rules[field]
      
      console.log(`Field: ${field}`)
      console.log(`Value: ${value}`)
      console.log(`Rule: ${rule}`)
      
      if (rule === 'required' && !value) {
        console.warn(`⚠️ ${field} is required but empty`)
      }
      if (rule.minLength && value?.length < rule.minLength) {
        console.warn(`⚠️ ${field} is too short (min: ${rule.minLength})`)
      }
    })
    
    console.groupEnd()
  }

  // Performance tracking
  const trackPerformance = (label) => {
    const startTime = performance.now()
    
    return {
      end: () => {
        const endTime = performance.now()
        const duration = (endTime - startTime).toFixed(2)
        console.log(`⏱️ ${label} took ${duration}ms`)
        return duration
      }
    }
  }

  // Network information logging
  const debugNetwork = async () => {
    console.group('📡 Network Information')
    console.log('User Agent:', navigator.userAgent)
    console.log('Online:', navigator.onLine)
    
    try {
      const response = await fetch('/api/health', { method: 'HEAD' })
      console.log('API Reachable:', response.ok)
      console.log('Response Headers:', {
        contentType: response.headers.get('content-type'),
        corsHeaders: {
          'access-control-allow-origin': response.headers.get('access-control-allow-origin'),
          'access-control-allow-methods': response.headers.get('access-control-allow-methods')
        }
      })
    } catch (e) {
      console.error('Network Check Failed:', e.message)
    }
    
    console.groupEnd()
  }

  return {
    debugFormData,
    debugRequest,
    debugResponse,
    debugError,
    debugFormValidation,
    trackPerformance,
    debugNetwork
  }
}
