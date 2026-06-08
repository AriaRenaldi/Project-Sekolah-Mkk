#!/usr/bin/env node

/**
 * Quick Diagnostic Script for Category API Issues
 * Run this in browser console or as Node.js script for quick debugging
 */

// ============================================
// Browser Console Version - Copy & Paste This
// ============================================

console.log(`
╔════════════════════════════════════════════════════════════╗
║     KASIR FRONTEND - Category API Diagnostic Tool         ║
║                                                            ║
║  This will help identify why POST /api/categories fails   ║
╚════════════════════════════════════════════════════════════╝
`);

// Test 1: Check if API is reachable
async function testAPIReachability() {
  console.log('\n📡 Test 1: Checking API Reachability...');
  try {
    const response = await fetch('http://127.0.0.1:8000/api/categories', {
      method: 'OPTIONS'  // CORS preflight
    });
    console.log('✅ API is reachable');
    console.log('Response headers:', {
      'Content-Type': response.headers.get('Content-Type'),
      'CORS Allow Origin': response.headers.get('Access-Control-Allow-Origin'),
      'Status': response.status
    });
    return true;
  } catch (error) {
    console.error('❌ API is NOT reachable');
    console.error('Error:', error.message);
    console.error('Check if backend server is running: php artisan serve');
    return false;
  }
}

// Test 2: Check FormData creation
function testFormDataCreation() {
  console.log('\n📋 Test 2: Testing FormData Creation...');
  try {
    const formData = new FormData();
    formData.append('name', 'Test Category');
    
    const entries = {};
    for (let [key, value] of formData.entries()) {
      entries[key] = value;
    }
    
    console.log('✅ FormData created successfully');
    console.log('Entries:', entries);
    return true;
  } catch (error) {
    console.error('❌ FormData creation failed');
    console.error('Error:', error.message);
    return false;
  }
}

// Test 3: Simulate API request
async function testAPIRequest() {
  console.log('\n📤 Test 3: Testing Actual API Request...');
  try {
    const formData = new FormData();
    formData.append('name', 'Diagnostic Test Category');
    
    console.log('Sending POST request with:');
    console.log('  Method: POST');
    console.log('  URL: http://127.0.0.1:8000/api/categories');
    console.log('  Body: FormData with name="Diagnostic Test Category"');
    
    const response = await fetch('http://127.0.0.1:8000/api/categories', {
      method: 'POST',
      body: formData
      // Note: No Content-Type header - browser sets it automatically
    });
    
    const data = await response.json();
    
    console.log(`\nResponse Status: ${response.status}`);
    
    if (response.status === 201 || response.status === 200) {
      console.log('✅ API request successful!');
      console.log('Response data:', data);
    } else if (response.status === 422) {
      console.error('❌ Validation Error (422)');
      console.error('Issues:', data.errors || data);
      console.log('\nTo fix:');
      console.log('- Check that "name" field is at least 2 characters');
      console.log('- If image upload: ensure file is valid image format');
      console.log('- Check backend validation rules in CategoryController');
    } else if (response.status === 500) {
      console.error('❌ Server Error (500)');
      console.error('Response:', data);
      console.log('\nTo fix:');
      console.log('1. Check Laravel error log: storage/logs/laravel.log');
      console.log('2. Ensure categories table exists: php artisan migrate');
      console.log('3. Verify CategoryController exists and is correct');
      console.log('4. Enable debug mode: APP_DEBUG=true in .env');
    } else {
      console.warn(`⚠️ Unexpected status code: ${response.status}`);
      console.log('Response:', data);
    }
    
    return response.status < 400;
  } catch (error) {
    console.error('❌ API Request Failed');
    console.error('Error:', error.message);
    console.error('Stack:', error.stack);
    return false;
  }
}

// Test 4: Check backend connectivity
async function testBackendHealth() {
  console.log('\n🏥 Test 4: Checking Backend Health...');
  try {
    const response = await fetch('http://127.0.0.1:8000/api/categories', {
      method: 'GET'  // Try to get categories list
    });
    
    console.log(`✅ Backend is responding (Status: ${response.status})`);
    
    if (response.status === 200) {
      const data = await response.json();
      console.log('Categories list retrieved successfully');
      console.log('Data:', data);
    } else {
      console.warn(`⚠️ GET request returned ${response.status}`);
    }
    return true;
  } catch (error) {
    console.error('❌ Backend is not responding or not reachable');
    console.error('Error:', error.message);
    console.log('\nEnsure Laravel server is running:');
    console.log('  php artisan serve');
    return false;
  }
}

// Test 5: Browser environment check
function testBrowserEnvironment() {
  console.log('\n🖥️ Test 5: Browser Environment Check...');
  
  console.log('User Agent:', navigator.userAgent.substring(0, 50) + '...');
  console.log('Online Status:', navigator.onLine ? '✅ Online' : '❌ Offline');
  console.log('localStorage available:', typeof(Storage) !== 'undefined' ? '✅ Yes' : '❌ No');
  
  // Check if fetch API is available
  console.log('Fetch API available:', typeof(fetch) !== 'undefined' ? '✅ Yes' : '❌ No');
  console.log('FormData API available:', typeof(FormData) !== 'undefined' ? '✅ Yes' : '❌ No');
  
  return navigator.onLine && typeof(fetch) !== 'undefined';
}

// Run all tests
async function runAllDiagnostics() {
  console.log('\n' + '='.repeat(60));
  console.log('RUNNING DIAGNOSTIC TESTS...');
  console.log('='.repeat(60));
  
  const results = {
    environment: testBrowserEnvironment(),
    reachability: await testAPIReachability(),
    formdata: testFormDataCreation(),
    health: await testBackendHealth(),
    request: await testAPIRequest()
  };
  
  console.log('\n' + '='.repeat(60));
  console.log('DIAGNOSTIC SUMMARY');
  console.log('='.repeat(60));
  
  Object.entries(results).forEach(([test, passed]) => {
    const icon = passed ? '✅' : '❌';
    console.log(`${icon} ${test.toUpperCase()}: ${passed ? 'PASSED' : 'FAILED'}`);
  });
  
  const allPassed = Object.values(results).every(r => r);
  
  if (allPassed) {
    console.log('\n🎉 All tests passed! Your setup looks good.');
  } else {
    console.log('\n⚠️ Some tests failed. See details above for fixes.');
  }
  
  return results;
}

// Export for use
if (typeof module !== 'undefined' && module.exports) {
  module.exports = {
    testAPIReachability,
    testFormDataCreation,
    testAPIRequest,
    testBackendHealth,
    testBrowserEnvironment,
    runAllDiagnostics
  };
}

// Run automatically when loaded in browser console
console.log('\n📖 To run full diagnostics, execute: runAllDiagnostics()');
console.log('\nOr run individual tests:');
console.log('  - testAPIReachability()');
console.log('  - testFormDataCreation()');
console.log('  - testAPIRequest()');
console.log('  - testBackendHealth()');
console.log('  - testBrowserEnvironment()');
