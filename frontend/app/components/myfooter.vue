<template>
    <footer class="bg-gray-200 text-white py-4 px-6 w-full">
    <div class="container mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
    <div class="flex flex-col items-center md:items-start text-center md:text-left">
      <img 
        src="~/assets/careview.png" 
        alt="Logo" 
        class="h-10  w-auto mb-1 object-contain self-center sm:self-auto hover:scale-105 transition-transform duration-300" 
      />
      <!-- Texte des avis juste en dessous -->
      <p class="text-sm text-gray-800 font-medium">
        ★★★★★ caReviews on our website
      </p>
    </div>

    <!-- Partie Droite : Droits réservés -->
    <div class="text-sm text-gray-800">
      &copy; 2026 All rights reserved.
    </div>
    </div>
</footer>   
</template>

<script>
export default {
    setup () {
        

        return {}
    }
}
</script>

<style lang="scss" scoped>

</style>