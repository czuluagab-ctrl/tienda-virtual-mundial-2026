'use client'

import Link from 'next/link'
import { useAuthStore } from '@/store/authStore'
import { useCartStore } from '@/store/cartStore'

export function Header() {
  const { isAuthenticated, user, logout } = useAuthStore()
  const { count } = useCartStore()

  return (
    <header className="bg-white shadow-md sticky top-0 z-50">
      <nav className="container mx-auto px-4 py-4 flex items-center justify-between">
        <Link href="/" className="flex items-center space-x-2">
          <div className="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center">
            <span className="text-white font-bold text-xl">🏆</span>
          </div>
          <span className="text-xl font-bold text-gray-900">Mundial 2026</span>
        </Link>

        <div className="flex items-center space-x-6">
          <Link href="/products" className="text-gray-700 hover:text-primary-600 transition-colors">
            Camisetas
          </Link>

          {isAuthenticated && (
            <Link href="/cart" className="relative text-gray-700 hover:text-primary-600 transition-colors">
              <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 8a2 2 0 100-4 2 2 0 000 4z" />
              </svg>
              {count > 0 && (
                <span className="absolute -top-2 -right-2 bg-red-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                  {count}
                </span>
              )}
            </Link>
          )}

          {isAuthenticated ? (
            <div className="flex items-center space-x-4">
              {user?.rol === 'admin' && (
                <Link href="/admin" className="text-gray-700 hover:text-primary-600 transition-colors">
                  Admin
                </Link>
              )}
              <span className="text-gray-700">{user?.nombre}</span>
              <button
                onClick={logout}
                className="text-red-600 hover:text-red-700 transition-colors"
              >
                Salir
              </button>
            </div>
          ) : (
            <div className="flex items-center space-x-4">
              <Link href="/login" className="text-primary-600 hover:text-primary-700 transition-colors">
                Iniciar Sesión
              </Link>
              <Link
                href="/register"
                className="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
              >
                Registrarse
              </Link>
            </div>
          )}
        </div>
      </nav>
    </header>
  )
}