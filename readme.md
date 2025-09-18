# Blog Kita

A modern blog platform built with **Laravel**, **Inertia.js**, and **Vue.js**.

## Features

- Laravel backend for robust API and business logic
- Inertia.js for seamless server-driven SPA experience
- Vue.js frontend for reactive UI
- Authentication, categories, tags, posts, and more

## Requirements

- PHP >= 8.1
- Composer
- Node.js & npm
- MySQL or compatible database

## Getting Started

1. **Clone the repository:**
	```sh
	git clone <your-repo-url>
	cd blog-kita
	```

2. **Install PHP dependencies:**
	```sh
	composer install
	```

3. **Install Node dependencies:**
	```sh
	npm install
	```

4. **Copy and configure environment:**
	```sh
	cp .env.example .env
	# Edit .env with your database and app settings
	```

5. **Generate application key:**
	```sh
	php artisan key:generate
	```

6. **Run migrations:**
	```sh
	php artisan migrate
	```

7. **Build frontend assets:**
	```sh
	npm run build
	# or for development
	npm run dev
	```

8. **Start the development server:**
	```sh
	php artisan serve
	```

Visit [http://localhost:8000](http://localhost:8000) to view the app.

## Folder Structure

- `app/` - Laravel application code (models, controllers, etc.)
- `resources/js/` - Vue.js frontend (pages, components, etc.)
- `routes/` - Laravel route definitions
- `public/` - Public assets and entry point

## Useful Commands

- `php artisan` - Laravel CLI
- `npm run dev` - Start Vite dev server
- `npm run build` - Build frontend assets

## License

This project is open-source and available under the [MIT license](LICENSE).
