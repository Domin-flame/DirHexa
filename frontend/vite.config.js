import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// En Docker, API_URL vaut http://backend:8000 ; sinon on vise Laravel en local
const apiUrl = process.env.API_URL || 'http://127.0.0.1:8000'

export default defineConfig({
  plugins: [react()],
  server: {
    proxy: { '/api': apiUrl },
    // Sous Windows, Docker ne signale pas les changements de fichiers : on interroge
    watch: process.env.CHOKIDAR_USEPOLLING ? { usePolling: true } : undefined,
  },
})
