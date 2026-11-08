<?php
// Cyber Garud Samhita (साइबर गरुड़ संहिता)
// Vercel Serverless Execution Bridge

// Set working directory to project root
chdir(dirname(__DIR__));

// Route request through standard public front controller
require __DIR__ . '/../public/index.php';
