import { api } from './api'
import type { Product } from './products'

export interface CartItem extends Product {
  cantidad: number
}

export interface CartResponse {
  success: boolean
  data: {
    items: CartItem[]
    total: number
    count: number
  }
}

export const cartService = {
  async getCart(): Promise<CartResponse['data']> {
    const response = await api.get<CartResponse>('/api/cart')
    return response.data
  },

  async addItem(productId: number, cantidad: number = 1): Promise<CartResponse['data']> {
    const response = await api.post<CartResponse>('/api/cart', {
      product_id: productId,
      cantidad,
    })
    return response.data
  },

  async updateItem(itemId: number, cantidad: number): Promise<CartResponse['data']> {
    const response = await api.put<CartResponse>(`/api/cart/${itemId}`, {
      cantidad,
    })
    return response.data
  },

  async removeItem(itemId: number): Promise<CartResponse['data']> {
    const response = await api.delete<CartResponse>(`/api/cart/${itemId}`)
    return response.data
  },

  async clearCart(): Promise<CartResponse['data']> {
    const response = await api.delete<CartResponse>('/api/cart/clear')
    return response.data
  },
}