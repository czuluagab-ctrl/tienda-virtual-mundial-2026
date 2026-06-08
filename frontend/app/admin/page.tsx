'use client'

import Link from 'next/link'
import { useAuthStore } from '@/store/authStore'

export default function AdminPage() {
  const { user, isAuthenticated } = useAuthStore()

  if (!isAuthenticated || user?.rol !== 'admin') {
    return (
      <div className="container mx-auto px-4 py-16 text-center">
        <p className="text-xl text-gray-600">No tienes acceso a esta página</p>
      </div>
    )
  }

  return (
    <div className="container mx-auto px-4 py-8">
      <h1 className="text-3xl font-bold text-gray-900 mb-8">Panel de Administración</h1>
      
      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
        <Link href="/admin/products">
          <div className="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow cursor-pointer">
            <div className="flex items-center gap-4">
              <div className="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                <svg className="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 7l-8 5-8-5V3l8 5 8-5z" />
                </svg>
              </div>
              <div>
                <h2 className="text-xl font-semibold">Gestión de Productos</h2>
                <p className="text-gray-600">Crear, editar y eliminar productos</p>
              </div>
            </div>
          </div>
        </Link>
        
        <Link href="/admin/orders">
          <div className="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow cursor-pointer">
            <div className="flex items-center gap-4">
              <div className="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                <svg className="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
              </div>
              <div>
                <h2 className="text-xl font-semibold">Gestión de Pedidos</h2>
                <p className="text-gray-600">Ver y actualizar estado de pedidos</p>
              </div>
            </div>
          </div>
        </Link>
      </div>
    </div>
  )
}