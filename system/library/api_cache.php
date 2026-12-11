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
     * @var object|null Database instance (lazy loaded)
     */
    private ?object $db = null;

    /**
     * Constructor
     *
     * @param object      $cache Cache instance
     * @param object|null $db    Database instance (optional)
     */
    public function __construct(object $cache, ?object $db = null) {
        $this->cache = $cache;
        $this->db = $db;
    }

    /**
     * Get all configured language IDs
     *
     * @return array<int>
     */
    private function getLanguageIds(): array {
        if (!$this->db) {
            return [];
        }

        $query = $this->db->query("SELECT `language_id` FROM `" . DB_PREFIX . "language`");

        $ids = [];
        foreach ($query->rows as $row) {
            $ids[] = (int)$row['language_id'];
        }

        return $ids;
    }

    /**
     * Invalidate all API caches
     * Call this when products, categories, or related data changes
     *
     * @return void
     */
    public function invalidateAll(): void {
        $this->invalidateInitialData();
        $this->invalidateFashionData();
        $this->invalidateAllCategoryData();
    }

    /**
     * Invalidate initial data cache (all language variants)
     * Call this when main categories, random products, combo products, or offers change
     *
     * @return void
     */
    public function invalidateInitialData(): void {
        foreach ($this->getLanguageIds() as $language_id) {
            $this->cache->delete('api.initial_data.' . $language_id);
        }
    }

    /**
     * Invalidate fashion data cache (all language variants)
     *
     * @return void
     */
    public function invalidateFashionData(): void {
        foreach ($this->getLanguageIds() as $language_id) {
            $this->cache->delete('api.fashion_data.' . $language_id);
        }
    }

    /**
     * Invalidate category data cache for a specific category (all languages)
     * Call this when products in a category change
     *
     * @param int $category_id
     *
     * @return void
     */
    public function invalidateCategoryData(int $category_id): void {
        foreach ($this->getLanguageIds() as $language_id) {
            $this->cache->delete('api.category_data.' . $category_id . '.' . $language_id);
        }
    }

    /**
     * Invalidate category data cache for all categories (all languages)
     * Call this when category structure changes or when it is not known
     * which categories are affected.
     *
     * @return void
     */
    public function invalidateAllCategoryData(): void {
        if (!$this->db) {
            return;
        }

        $query = $this->db->query("SELECT `category_id` FROM `" . DB_PREFIX . "category`");

        $language_ids = $this->getLanguageIds();

        foreach ($query->rows as $row) {
            $category_id = (int)$row['category_id'];

            foreach ($language_ids as $language_id) {
                $this->cache->delete('api.category_data.' . $category_id . '.' . $language_id);
            }
        }
    }
}
