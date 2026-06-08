import { api } from './api'
import type { Product } from './products'

export interface Order {
  id: number
  user_id: number
  total: number
  estado: 'pendiente' | 'pagado' | 'enviado' | 'entregado' | 'cancelado'
  created_at: string
  usuario_nombre?: string
  usuario_email?: string
  items?: OrderDetail[]
}

export interface OrderDetail {
  id: number
  order_id: number
  product_id: number
  cantidad: number
  precio: number
  nombre?: string
  seleccion?: string
  talla?: string
  imagen?: string
}

export interface OrdersResponse {
  success: boolean
  data: Order[]
}

export interface OrderResponse {
  success: boolean
  data: Order
}

export const ordersService = {
  async getAll(): Promise<Order[]> {
    const response = await api.get<OrdersResponse>('/api/orders')
    return response.data || response
  },

  async getById(id: number): Promise<Order> {
    const response = await api.get<OrderResponse>(`/api/orders/${id}`)
    return response.data
  },

  async create(): Promise<Order> {
    const response = await api.post<OrderResponse>('/api/orders', {})
    return response.data
  },

  async updateStatus(id: number, estado: string): Promise<Order> {
    return api.put<Order>(`/api/orders/${id}`, { estado })
  },

  async getStats(): Promise<any> {
    return api.get('/api/orders/stats')
  },
}