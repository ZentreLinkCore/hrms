echo "Starting Laravel server..."
(php -d upload_max_filesize=100M -d post_max_size=100M -d memory_limit=256M artisan serve --host=0.0.0.0 --port=8000 &)

echo "Starting Vue.js server..."
(npm run dev)
