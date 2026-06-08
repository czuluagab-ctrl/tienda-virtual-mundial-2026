'use client'

import { useEffect, useState, useRef } from 'react'
import { useRouter } from 'next/navigation'
import { useAuthStore } from '@/store/authStore'
import { productsService, type Product } from '@/services/products'
import { uploadService } from '@/services/upload'
import { Input } from '@/components/ui/Input'
import { Select } from '@/components/ui/Select'
import { Button } from '@/components/ui/Button'

export default function AdminProductsPage() {
  const { isAuthenticated, user } = useAuthStore()
  const router = useRouter()
  
  const [products, setProducts] = useState<Product[]>([])
  const [loading, setLoading] = useState(true)
  const [editingProduct, setEditingProduct] = useState<Product | null>(null)
  const [showForm, setShowForm] = useState(false)
  const [uploading, setUploading] = useState(false)
  const fileInputRef = useRef<HTMLInputElement>(null)
  
  const [formData, setFormData] = useState({
    nombre: '',
    seleccion: '',
    precio: '',
    stock: '',
    talla: 'M',
    imagen: '',
  })

  useEffect(() => {
    if (!isAuthenticated || user?.rol !== 'admin') {
      router.push('/')
      return
    }
    fetchProducts()
  }, [isAuthenticated, user, router])

  const fetchProducts = async () => {
    setLoading(true)
    try {
      const data = await productsService.getAll()
      setProducts(data)
    } catch (error) {
      console.error('Error fetching products:', error)
    } finally {
      setLoading(false)
    }
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)

    try {
      const productData = {
        nombre: formData.nombre,
        seleccion: formData.seleccion,
        precio: parseFloat(formData.precio),
        stock: parseInt(formData.stock),
        talla: formData.talla as 'S' | 'M' | 'L' | 'XL' | 'XXL',
        imagen: formData.imagen || null,
      }

      if (editingProduct) {
        await productsService.update(editingProduct.id, productData)
      } else {
        await productsService.create(productData)
      }

      setShowForm(false)
      setEditingProduct(null)
      setFormData({ nombre: '', seleccion: '', precio: '', stock: '', talla: 'M', imagen: '' })
      fetchProducts()
    } catch (error) {
      console.error('Error saving product:', error)
    } finally {
      setLoading(false)
    }
  }

  const handleEdit = (product: Product) => {
    setEditingProduct(product)
    setFormData({
      nombre: product.nombre,
      seleccion: product.seleccion,
      precio: product.precio.toString(),
      stock: product.stock.toString(),
      talla: product.talla,
      imagen: product.imagen || '',
    })
    setShowForm(true)
  }

  const handleDelete = async (id: number) => {
    if (!confirm('¿Estás seguro de eliminar este producto?')) return
    
    setLoading(true)
    try {
      await productsService.delete(id)
      fetchProducts()
    } catch (error) {
      console.error('Error deleting product:', error)
    } finally {
      setLoading(false)
    }
  }

  const handleCancel = () => {
    setShowForm(false)
    setEditingProduct(null)
    setFormData({ nombre: '', seleccion: '', precio: '', stock: '', talla: 'M', imagen: '' })
  }

  const handleImageUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0]
    if (!file) return

    setUploading(true)
    try {
      const url = await uploadService.uploadImage(file, formData.seleccion || 'general')
      setFormData({ ...formData, imagen: url })
    } catch (error) {
      console.error('Error uploading image:', error)
      alert('Error al subir la imagen')
    } finally {
      setUploading(false)
    }
  }

  return (
    <div className="container mx-auto px-4 py-8">
      <div className="flex justify-between items-center mb-8">
        <h1 className="text-3xl font-bold text-gray-900">Gestión de Productos</h1>
        <Button onClick={() => setShowForm(true)}>Nuevo Producto</Button>
      </div>

      {showForm && (
        <div className="bg-white rounded-lg shadow-md p-6 mb-8">
          <h2 className="text-xl font-semibold mb-4">
            {editingProduct ? 'Editar Producto' : 'Nuevo Producto'}
          </h2>
          <form onSubmit={handleSubmit} className="space-y-4">
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <Input
                label="Nombre"
                value={formData.nombre}
                onChange={(e) => setFormData({ ...formData, nombre: e.target.value })}
                required
              />
              <Input
                label="Selección"
                value={formData.seleccion}
                onChange={(e) => setFormData({ ...formData, seleccion: e.target.value })}
                required
              />
            </div>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
              <Input
                label="Precio"
                type="number"
                step="0.01"
                value={formData.precio}
                onChange={(e) => setFormData({ ...formData, precio: e.target.value })}
                required
              />
              <Input
                label="Stock"
                type="number"
                value={formData.stock}
                onChange={(e) => setFormData({ ...formData, stock: e.target.value })}
                required
              />
              <Select
                label="Talla"
                value={formData.talla}
                onChange={(e) => setFormData({ ...formData, talla: e.target.value })}
                options={[
                  { value: 'S', label: 'S' },
                  { value: 'M', label: 'M' },
                  { value: 'L', label: 'L' },
                  { value: 'XL', label: 'XL' },
                  { value: 'XXL', label: 'XXL' },
                ]}
              />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">
                Imagen del Producto
              </label>
              <input
                type="file"
                ref={fileInputRef}
                onChange={handleImageUpload}
                accept="image/*"
                className="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100"
              />
              {uploading && <p className="text-sm text-gray-500 mt-1">Subiendo imagen...</p>}
              {formData.imagen && (
                <div className="mt-2">
                  <img src={formData.imagen} alt="Preview" className="h-20 w-20 object-cover rounded" />
                  <p className="text-xs text-gray-500 mt-1">{formData.imagen}</p>
                </div>
              )}
            </div>
            <div className="flex gap-4">
              <Button type="submit" isLoading={loading}>
                {editingProduct ? 'Actualizar' : 'Crear'}
              </Button>
              <Button type="button" variant="outline" onClick={handleCancel}>
                Cancelar
              </Button>
            </div>
          </form>
        </div>
      )}

      {loading && !showForm ? (
        <div className="text-center py-8">Cargando...</div>
      ) : (
        <div className="bg-white rounded-lg shadow-md overflow-hidden">
          <table className="w-full">
            <thead className="bg-gray-50">
              <tr>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Selección</th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Precio</th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Talla</th>
                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-200">
              {products.map((product) => (
                <tr key={product.id} className="hover:bg-gray-50">
                  <td className="px-6 py-4 whitespace-nowrap text-sm">{product.id}</td>
                  <td className="px-6 py-4 whitespace-nowrap text-sm font-medium">{product.nombre}</td>
                  <td className="px-6 py-4 whitespace-nowrap text-sm">{product.seleccion}</td>
                  <td className="px-6 py-4 whitespace-nowrap text-sm">${Number(product.precio).toFixed(2)}</td>
                  <td className="px-6 py-4 whitespace-nowrap text-sm">{product.stock}</td>
                  <td className="px-6 py-4 whitespace-nowrap text-sm">{product.talla}</td>
                  <td className="px-6 py-4 whitespace-nowrap text-right text-sm">
                    <button
                      onClick={() => handleEdit(product)}
                      className="text-primary-600 hover:text-primary-700 mr-4"
                    >
                      Editar
                    </button>
                    <button
                      onClick={() => handleDelete(product.id)}
                      className="text-red-600 hover:text-red-700"
                    >
                      Eliminar
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  )
}