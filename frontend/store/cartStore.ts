import { create } from 'zustand'
import { cartService, type CartItem } from '@/services/cart'

interface CartState {
  items: CartItem[]
  total: number
  count: number
  isLoading: boolean
  error: string | null
  
  fetchCart: () => Promise<void>
  addItem: (productId: number, cantidad?: number) => Promise<void>
  updateItem: (itemId: number, cantidad: number) => Promise<void>
  removeItem: (itemId: number) => Promise<void>
  clearCart: () => Promise<void>
  clearError: () => void
}

export const useCartStore = create<CartState>()((set, get) => ({
  items: [],
  total: 0,
  count: 0,
  isLoading: false,
  error: null,

  fetchCart: async () => {
    set({ isLoading: true, error: null })
    try {
      const data = await cartService.getCart()
      set({
        items: data.items,
        total: data.total,
        count: data.count,
        isLoading: false,
      })
    } catch (error: any) {
      set({
        error: error.message || 'Error al cargar el carrito',
        isLoading: false,
      })
    }
  },

  addItem: async (productId: number, cantidad: number = 1) => {
    set({ isLoading: true, error: null })
    try {
      const data = await cartService.addItem(productId, cantidad)
      set({
        items: data.items,
        total: data.total,
        count: data.count,
        isLoading: false,
      })
    } catch (error: any) {
      set({
        error: error.message || 'Error al agregar al carrito',
        isLoading: false,
      })
      throw error
    }
  },

  updateItem: async (itemId: number, cantidad: number) => {
    set({ isLoading: true, error: null })
    try {
      const data = await cartService.updateItem(itemId, cantidad)
      set({
        items: data.items,
        total: data.total,
        count: data.count,
        isLoading: false,
      })
    } catch (error: any) {
      set({
        error: error.message || 'Error al actualizar',
        isLoading: false,
      })
      throw error
    }
  },

  removeItem: async (itemId: number) => {
    set({ isLoading: true, error: null })
    try {
      const data = await cartService.removeItem(itemId)
      set({
        items: data.items,
        total: data.total,
        count: data.count,
        isLoading: false,
      })
    } catch (error: any) {
      set({
        error: error.message || 'Error al eliminar',
        isLoading: false,
      })
      throw error
    }
  },

  clearCart: async () => {
    set({ isLoading: true, error: null })
    try {
      const data = await cartService.clearCart()
      set({
        items: [],
        total: 0,
        count: 0,
        isLoading: false,
      })
    } catch (error: any) {
      set({
        error: error.message || 'Error al vaciar',
        isLoading: false,
      })
      throw error
    }
  },

  clearError: () => set({ error: null }),
}))