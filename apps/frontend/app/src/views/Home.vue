<template>
  <div class="home">
    <CategoryList :categories="categories" />
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, onMounted } from 'vue'
import CategoryList from '../components/CategoryList.vue'
import axios from 'axios'

interface Category {
  id: number
  name: string
}

export default defineComponent({
  name: 'Home',
  components: { CategoryList },
  setup() {
    const categories = ref<Category[]>([])

    onMounted(async () => {
      try {
        const response = await axios.get<Category[]>('/api/categories')
        categories.value = response.data
      } catch (err) {
        console.error('Erreur API:', err)
      }
    })

    return { categories }
  }
})
</script>

<style scoped>
.home {
  padding: 2rem;
}
</style>
