<?php
namespace Opencart\System\Library;

/**
 * API Cache Helper
 * 
 * Provides centralized cache management for API responses.
 * Handles cache invalidation for product/category data changes.
 */
class ApiCache {
    /**
     * @var object Cache instance
     */
    private object $cache;

    /**
     * Constructor
     *
     * @param object $cache Cache instance
     */
    public function __construct(object $cache) {
        $this->cache = $cache;
    }

    /**
     * Invalidate all API caches
     * Call this when products, categories, or related data changes
     *
     * @return void
     */
    public function invalidateAll(): void {
        $this->cache->delete('api.initial_data');
        $this->cache->delete('api.category_data');
    }

    /**
     * Invalidate initial data cache
     * Call this when main categories, random products, combo products, or offers change
     *
     * @return void
     */
    public function invalidateInitialData(): void {
        $this->cache->delete('api.initial_data');
    }

    /**
     * Invalidate category data cache for a specific category
     * Call this when products in a category change
     *
     * @param int $category_id
     *
     * @return void
     */
    public function invalidateCategoryData(int $category_id): void {
        // Delete all language variants for this category
        $this->cache->delete('api.category_data.' . $category_id);
    }

    /**
     * Invalidate category data cache for all categories
     * Call this when category structure changes
     *
     * @return void
     */
    public function invalidateAllCategoryData(): void {
        $this->cache->delete('api.category_data');
    }
}
