const path = require('path');
const fs = require('fs');

const errorHandler = {
    /**
     * Middleware para manejar errores 404 (No encontrado)
     */
    handle404: (req, res, next) => {
        res.status(404).render('error-page', {
            status: 404,
            title: "Página no encontrada",
            message: "Lo sentimos, la página que estás buscando no existe o ha sido movida.",
            icon: "exclamation-triangle-fill",
            color: "danger",
            showHomeButton: true,
            showContactButton: true
        });
    },

    /**
     * Middleware para manejar errores 500 (Error del servidor)
     */
    handle500: (err, req, res, next) => {
        console.error(err.stack);
        res.status(500).render('error-page', {
            status: 500,
            title: "Error del servidor",
            message: "Algo salió mal en nuestro servidor. Por favor, inténtalo de nuevo más tarde.",
            icon: "gear-fill",
            color: "danger",
            showHomeButton: true,
            showReloadButton: true
        });
    },

    /**
     * Middleware para manejar errores 403 (Prohibido)
     */
    handle403: (req, res, next) => {
        res.status(403).render('error-page', {
            status: 403,
            title: "Acceso prohibido",
            message: "No tienes permiso para acceder a este recurso.",
            icon: "shield-lock-fill",
            color: "warning",
            showHomeButton: true,
            showBackButton: true
        });
    },

    /**
     * Middleware para manejar errores 401 (No autorizado)
     */
    handle401: (req, res, next) => {
        res.status(401).render('error-page', {
            status: 401,
            title: "No autorizado",
            message: "Debes autenticarte para acceder a este recurso.",
            icon: "key-fill",
            color: "primary",
            showLoginButton: true,
            showRegisterButton: true
        });
    },

    /**
     * Middleware para manejar errores 503 (Servicio no disponible)
     */
    handle503: (req, res, next) => {
        res.status(503).render('error-page', {
            status: 503,
            title: "Servicio no disponible",
            message: "Estamos realizando tareas de mantenimiento. Por favor, vuelve pronto.",
            icon: "clock-fill",
            color: "secondary",
            showHomeButton: true,
            showContactButton: true,
            showCountdown: true
        });
    },

    /**
     * Middleware para manejar otros errores
     */
    handleErrors: (err, req, res, next) => {
        if (err.status === 404) {
            return this.handle404(req, res, next);
        } else if (err.status === 403) {
            return this.handle403(req, res, next);
        } else if (err.status === 401) {
            return this.handle401(req, res, next);
        } else {
            return this.handle500(err, req, res, next);
        }
    }
};

module.exports = errorHandler;