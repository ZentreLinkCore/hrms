const cache = {
    cacheData: null,
    hasFetched: false,
};

export function setCache(data) {
    cache.cacheData = data;
    cache.hasFetched = true;
}

export function getCache() {
    return cache.cacheData;
}

export function hasCacheData() {
    return cache.hasFetched;
}

export function clearCacheData() {
    cache.cacheData = null;
    cache.hasFetched = false;
}
