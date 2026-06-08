'use client'

import { useEffect, useState, useCallback } from 'react'
import { useRouter } from 'next/navigation'
import { productsService, type Product, type ProductFilters } from '@/services/products'
import { ProductCard } from '@/components/products/ProductCard'
import { useCartStore } from '@/store/cartStore'
import { useAuthStore } from '@/store/authStore'
import { Select } from '@/components/ui/Select'

export default function ProductsPage() {
  const router = useRouter()
  const { isAuthenticated } = useAuthStore()
  const [products, setProducts] = useState<Product[]>([])
  const [loading, setLoading] = useState(true)
  const [filters, setFilters] = useState<ProductFilters>({})
  const [selecciones, setSelecciones] = useState<string[]>([])
  const [tallas, setTallas] = useState<string[]>([])
  const { addItem: addToCart } = useCartStore()

  useEffect(() => {
    const fetchFilters = async () => {
      try {
        const [sel, tall] = await Promise.all([
          productsService.getSelecciones(),
          productsService.getTallas(),
        ])
        setSelecciones(sel)
        setTallas(tall)
      } catch (error) {
        console.error('Error fetching filters:', error)
      }
    }
    fetchFilters()
  }, [])

  const fetchProducts = useCallback(async () => {
    setLoading(true)
    try {
      const data = await productsService.getAll(filters)
      setProducts(data)
    } catch (error) {
      console.error('Error fetching products:', error)
    } finally {
      setLoading(false)
    }
  }, [filters])

  useEffect(() => {
    fetchProducts()
  }, [fetchProducts])

  const handleFilterChange = (key: string, value: string) => {
    setFilters((prev) => ({
      ...prev,
      [key]: value || undefined,
    }))
  }

  const handleAddToCart = async (productId: number) => {
    if (!isAuthenticated) {
      router.push('/login')
      return
    }
    await addToCart(productId)
  }

  const seleccionOptions = [
    { value: '', label: 'Todas las selecciones' },
    ...selecciones.map((s) => ({ value: s, label: s })),
  ]

  const tallaOptions = [
    { value: '', label: 'Todas las tallas' },
    ...tallas.map((t) => ({ value: t, label: t })),
  ]

  return (
    <div className="container mx-auto px-4 py-8">
      <div className="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
        <div>
          <h1 className="text-3xl md:text-4xl font-bold text-gray-900">
            Catálogo de Camisetas
          </h1>
          <p className="text-gray-600 mt-2">
            Explora todas las selecciones del Mundial 2026
          </p>
        </div>
        <div className="w-full md:w-auto mt-4 md:mt-0">
          <input
            type="text"
            placeholder="Buscar..."
            value={filters.busqueda || ''}
            onChange={(e) => handleFilterChange('busqueda', e.target.value)}
            className="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
          />
        </div>
      </div>

      <div className="bg-white rounded-lg shadow-md p-4 mb-8">
        <div className="flex flex-wrap gap-4">
          <div className="w-full md:w-48">
            <Select
              label="Selección"
              options={seleccionOptions}
              value={filters.seleccion || ''}
              onChange={(e) => handleFilterChange('seleccion', e.target.value)}
            />
          </div>
          <div className="w-full md:w-32">
            <Select
              label="Talla"
              options={tallaOptions}
              value={filters.talla || ''}
              onChange={(e) => handleFilterChange('talla', e.target.value)}
            />
          </div>
          <div className="w-full md:w-32">
            <label className="block text-sm font-medium text-gray-700 mb-1">
              Mín Precio
            </label>
            <input
              type="number"
              placeholder="0"
              value={filters.min_precio || ''}
              onChange={(e) => handleFilterChange('min_precio', e.target.value)}
              className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
            />
          </div>
          <div className="w-full md:w-32">
            <label className="block text-sm font-medium text-gray-700 mb-1">
              Máx Precio
            </label>
            <input
              type="number"
              placeholder="999"
              value={filters.max_precio || ''}
              onChange={(e) => handleFilterChange('max_precio', e.target.value)}
              className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
            />
          </div>
        </div>
      </div>

      {loading ? (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          {[...Array(8)].map((_, i) => (
            <div key={i} className="bg-white rounded-xl h-80 animate-pulse" />
          ))}
        </div>
      ) : products.length === 0 ? (
        <div className="text-center py-16">
          <p className="text-xl text-gray-600">No se encontraron productos</p>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          {products.map((product) => (
            <ProductCard
              key={product.id}
              product={product}
              onAddToCart={handleAddToCart}
            />
          ))}
        </div>
      )}
    </div>
  )
}