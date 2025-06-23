const express = require('express');
const path = require('path');
const app = express();

// Servir archivos estáticos
app.use(express.static('public'));

// Manejo de errores
app.use((req, res) => {
    res.status(404).sendFile(path.join(__dirname, 'public', 'error-pages', '404.html'));
});

app.use((err, req, res, next) => {
    console.error(err.stack);
    res.status(500).sendFile(path.join(__dirname, 'public', 'error-pages', '500.html'));
});

app.listen(3000, () => {
    console.log('Servidor corriendo en http://localhost:3000');
});