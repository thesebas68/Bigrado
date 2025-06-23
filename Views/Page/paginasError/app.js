const express = require('express');
const path = require('path');
const errorHandler = require('./errorMiddleware');

const app = express();

// Configuración del motor de vistas (EJS en este caso)
app.set('views', path.join(__dirname, 'views'));
app.set('view engine', 'ejs');

// Middleware para archivos estáticos
app.use(express.static(path.join(__dirname, 'public')));

// Rutas de tu aplicación
app.get('/', (req, res) => {
    res.send('Página principal');
});

// Simular un error 500 (para propósitos de prueba)
app.get('/error500', (req, res, next) => {
    next(new Error('Error de prueba 500'));
});

// Simular un error 404
app.get('/error404', (req, res, next) => {
    const err = new Error('Recurso no encontrado');
    err.status = 404;
    next(err);
});

// Middleware para manejar errores 404 (debe ir después de tus rutas)
app.use(errorHandler.handle404);

// Middleware para manejar otros errores
app.use(errorHandler.handleErrors);

// Iniciar el servidor
const PORT = process.env.PORT || 3000;
app.listen(PORT, () => {
    console.log(`Servidor corriendo en http://localhost:${PORT}`);
});