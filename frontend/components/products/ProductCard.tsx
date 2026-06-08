'use client'

import Image from 'next/image'
import Link from 'next/link'
import { Card } from '@/components/ui/Card'
import { Button } from '@/components/ui/Button'
import type { Product } from '@/services/products'

interface ProductCardProps {
  product: Product
  onAddToCart?: (productId: number) => Promise<void>
}

export function ProductCard({ product, onAddToCart }: ProductCardProps) {
  const handleAddToCart = async (e: React.MouseEvent) => {
    e.preventDefault()
    e.stopPropagation()
    if (onAddToCart) {
      try {
        await onAddToCart(product.id)
      } catch (error) {
        console.error('Error adding to cart:', error)
      }
    }
  }

  return (
    <Link href={`/products/${product.id}`}>
      <Card className="group hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 h-full flex flex-col">
        <div className="relative aspect-square bg-gray-100 overflow-hidden">
          {product.imagen ? (
            <Image
              src={product.imagen}
              alt={product.nombre}
              fill
              className="object-cover group-hover:scale-110 transition-transform duration-300"
            />
          ) : (
            <div className="flex items-center justify-center h-full text-gray-400">
              <svg className="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1} d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
          )}
          <div className="absolute top-2 right-2">
            <span className="px-2 py-1 text-xs font-semibold bg-primary-600 text-white rounded-full">
              {product.talla}
            </span>
          </div>
        </div>
        <div className="p-4 flex-1 flex flex-col">
          <span className="text-sm text-primary-600 font-medium">{product.seleccion}</span>
          <h3 className="text-lg font-semibold text-gray-900 mt-1 line-clamp-2">{product.nombre}</h3>
          <div className="mt-auto pt-3 flex items-center justify-between">
            <span className="text-xl font-bold text-gray-900">${Number(product.precio).toFixed(2)}</span>
            {product.stock > 0 ? (
              <Button size="sm" onClick={handleAddToCart}>
                Agregar
              </Button>
            ) : (
              <span className="text-sm text-red-600 font-medium">Agotado</span>
            )}
          </div>
        </div>
      </Card>
    </Link>
  )
}