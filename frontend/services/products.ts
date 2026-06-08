import { api } from './api'

export interface Product {
  id: number
  nombre: string
  seleccion: string
  precio: number
  stock: number
  talla: 'S' | 'M' | 'L' | 'XL' | 'XXL'
  imagen: string | null
  created_at: string
}

export interface ProductsResponse {
  success: boolean
  data: Product[]
  message?: string
}

export interface ProductFilters {
  seleccion?: string
  talla?: string
  min_precio?: number
  max_precio?: number
  busqueda?: string
  limit?: number
}

export const productsService = {
  async getAll(filters: ProductFilters = {}): Promise<Product[]> {
    const params = new URLSearchParams()
    Object.entries(filters).forEach(([key, value]) => {
      if (value !== undefined && value !== null && value !== '') {
        params.append(key, String(value))
      }
    })
    const query = params.toString() ? `?${params.toString()}` : ''
    const response = await api.get<ProductsResponse>(`/api/products${query}`)
    return response.data || response
  },

  async getById(id: number): Promise<Product> {
    const response = await api.get<{ success: boolean; data: Product }>(`/api/products/${id}`)
    return response.data
  },

  async create(data: Omit<Product, 'id' | 'created_at'>): Promise<Product> {
    return api.post<Product>('/api/products', data)
  },

  async update(id: number, data: Partial<Product>): Promise<Product> {
    return api.put<Product>(`/api/products/${id}`, data)
  },

  async delete(id: number): Promise<void> {
    return api.delete(`/api/products/${id}`)
  },

  async getSelecciones(): Promise<string[]> {
    const response = await api.get<{ success: boolean; data: string[] }>('/api/products/selecciones')
    return response.data || response
  },

  async getTallas(): Promise<string[]> {
    const response = await api.get<{ success: boolean; data: string[] }>('/api/products/tallas')
    return response.data || response
  },
}