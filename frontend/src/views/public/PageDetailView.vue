<template>
  <div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <article class="prose prose-lg max-w-none p-8">
          <h1>Page Detail View</h1>
          <p>Page slug: {{ $route.params.slug }}</p>
          <p class="text-gray-500">This view will display page content.</p>
        </article>
      </div>
    </div>
  </div>
</template>
