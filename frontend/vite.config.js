import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// https://vite.dev/config/
export default defineConfig({
  plugins: [vue()],
  server: {
    port: 3000,
    host: '0.0.0.0',
    proxy: {
      '/api': {
        target: process.env.NODE_ENV === 'production' 
          ? 'http://backend:80' 
          : 'http://localhost:8000',
        changeOrigin: true,
      }
    }
  },
  // For production builds, we don't need proxy since nginx handles it
  build: {
    outDir: 'dist',
    sourcemap: false,
  }
})
