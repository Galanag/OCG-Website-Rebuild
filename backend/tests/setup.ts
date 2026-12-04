// Test setup file - runs before all tests
// Set required environment variables before any imports

process.env.SMTP_PORT = "587";
process.env.SMTP_HOST = "localhost";
process.env.SMTP_SECURE = "false";
process.env.SMTP_USER = "";
process.env.SMTP_PASSWORD = "";
process.env.SMTP_FROM = "";
process.env.EXPOSE_PASSWORD_RESET = "false";
process.env.NODE_ENV = "test";