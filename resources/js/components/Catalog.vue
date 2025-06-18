<template>
  <div class="catalog-container">
    <div class="catalog-header">
      <h1>Katalog Produk</h1>
      <div class="catalog-filters">
        <input 
          type="text" 
          v-model="searchQuery" 
          placeholder="Cari produk..." 
          class="search-input"
        >
        <select v-model="selectedCategory" class="category-select">
          <option value="">Semua Kategori</option>
          <option v-for="category in categories" :key="category.id" :value="category.id">
            {{ category.name }}
          </option>
        </select>
      </div>
    </div>

    <div class="products-grid">
      <div v-for="product in filteredProducts" :key="product.id" class="product-card">
        <img :src="product.image" :alt="product.name" class="product-image">
        <div class="product-info">
          <h3>{{ product.name }}</h3>
          <p class="product-price">Rp {{ formatPrice(product.price) }}</p>
          <p class="product-description">{{ product.description }}</p>
          <button @click="addToCart(product)" class="add-to-cart-btn">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Catalog',
  data() {
    return {
      products: [],
      categories: [],
      searchQuery: '',
      selectedCategory: '',
      loading: false
    }
  },
  computed: {
    filteredProducts() {
      return this.products.filter(product => {
        const matchesSearch = product.name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                            product.description.toLowerCase().includes(this.searchQuery.toLowerCase())
        const matchesCategory = !this.selectedCategory || product.category_id === this.selectedCategory
        return matchesSearch && matchesCategory
      })
    }
  },
  methods: {
    formatPrice(price) {
      return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
    },
    async fetchProducts() {
      this.loading = true
      try {
        const response = await fetch('/api/products')
        this.products = await response.json()
      } catch (error) {
        console.error('Error fetching products:', error)
      }
      this.loading = false
    },
    async fetchCategories() {
      try {
        const response = await fetch('/api/categories')
        this.categories = await response.json()
      } catch (error) {
        console.error('Error fetching categories:', error)
      }
    },
    addToCart(product) {
      // Implementasi logika tambah ke keranjang
      this.$emit('add-to-cart', product)
    }
  },
  mounted() {
    this.fetchProducts()
    this.fetchCategories()
  }
}
</script>

<style scoped>
.catalog-container {
  padding: 2rem;
  max-width: 1200px;
  margin: 0 auto;
}

.catalog-header {
  margin-bottom: 2rem;
}

.catalog-filters {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
}

.search-input,
.category-select {
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1rem;
}

.search-input {
  flex: 1;
}

.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 2rem;
}

.product-card {
  border: 1px solid #eee;
  border-radius: 8px;
  overflow: hidden;
  transition: transform 0.2s;
}

.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.product-image {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

.product-info {
  padding: 1rem;
}

.product-price {
  font-size: 1.25rem;
  font-weight: bold;
  color: #2c3e50;
  margin: 0.5rem 0;
}

.product-description {
  color: #666;
  font-size: 0.9rem;
  margin-bottom: 1rem;
}

.add-to-cart-btn {
  width: 100%;
  padding: 0.75rem;
  background-color: #42b983;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.2s;
}

.add-to-cart-btn:hover {
  background-color: #3aa876;
}
</style> 