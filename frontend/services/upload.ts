import API_URL from './api'

export interface UploadResponse {
  success: boolean
  data: {
    url: string
  }
  message?: string
}

export const uploadService = {
  async uploadImage(file: File, seleccion: string): Promise<string> {
    const token = localStorage.getItem('token')
    
    const formData = new FormData()
    formData.append('imagen', file)
    formData.append('seleccion', seleccion)

    const response = await fetch(`${API_URL}/api/upload`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
      },
      body: formData,
    })

    if (!response.ok) {
      const error = await response.json()
      throw new Error(error.message || 'Error al subir imagen')
    }

    const data: UploadResponse = await response.json()
    return data.data.url
  },
}