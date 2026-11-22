
import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  plugins: [react()],

  server: {
    proxy: {
      '/api': {
        target: 'http://localhost',
        changeOrigin: true,
        rewrite: () => '/pangutanabai-backend/api.php'
      },

      '/uploads': {
        target: 'http://localhost',
        changeOrigin: true,
        rewrite: (path) => '/pangutanabai-backend' + path
      }
    }
  }
})
