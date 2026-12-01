import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// Le proxy envoie /api vers Laravel : pas de CORS à gérer en développement
export default defineConfig({
  plugins: [react()],
  server: {
    proxy: { '/api': 'http://127.0.0.1:8000' },
  },
})
