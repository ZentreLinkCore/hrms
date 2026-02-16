echo "Starting Laravel server..."
(php artisan serve --host=0.0.0.0 --port=8000 &)

echo "Starting Vue.js server..."
(npm run dev)
