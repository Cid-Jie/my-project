<template>
  <div>
    <h1>Liste des Programs</h1>
    <ul>
      <li v-for="program in programs" :key="program.id">
        <h3>{{ program.title }} <small>({{ program.category.name }})</small></h3>
        <p>{{ program.synopsis }}</p>
        <img v-if="program.poster" :src="program.poster" :alt="program.title" width="150" />
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const programs = ref([])

onMounted(async () => {
  try {
    const res = await axios.get('api/programs')
    console.log(res.data)
    programs.value = res.data
  } catch (err) {
    console.error('Erreur API:', err)
  }
})
</script>
