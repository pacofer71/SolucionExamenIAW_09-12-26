-- Tabla
CREATE TABLE amenazas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT NOT NULL,
    tipo ENUM(
        'inyeccion',
        'autenticacion',
        'red',
        'malware'
    ) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Datos

INSERT INTO amenazas (nombre, descripcion, tipo) VALUES
(
    'SQL Injection',
    'Ataque que introduce instrucciones SQL maliciosas en los campos de entrada de una aplicación para manipular consultas a la base de datos.',
    'inyeccion'
),
(
    'XSS (Cross-Site Scripting)',
    'Ataque que consiste en inyectar código JavaScript malicioso en páginas web que posteriormente se ejecuta en el navegador de otros usuarios.',
    'inyeccion'
),
(
    'Command Injection',
    'Ataque que permite ejecutar comandos del sistema operativo mediante entradas manipuladas en una aplicación vulnerable.',
    'inyeccion'
),
(
    'Fuerza bruta',
    'Ataque que consiste en probar repetidamente diferentes combinaciones de contraseñas hasta conseguir acceso a una cuenta.',
    'autenticacion'
),
(
    'Phishing',
    'Técnica de ingeniería social que utiliza mensajes o páginas fraudulentas para engañar a los usuarios y obtener sus credenciales o información personal.',
    'autenticacion'
),
(
    'Credential Stuffing',
    'Ataque que utiliza combinaciones de usuario y contraseña filtradas de otros servicios para intentar acceder a diferentes cuentas.',
    'autenticacion'
),
(
    'DDoS',
    'Ataque de denegación de servicio distribuido que genera un volumen elevado de tráfico desde múltiples equipos para saturar un servidor.',
    'red'
),
(
    'Man in the Middle',
    'Ataque en el que un atacante intercepta la comunicación entre dos partes para obtener información o modificar los datos transmitidos.',
    'red'
),
(
    'Ransomware',
    'Tipo de malware que cifra los archivos de una víctima y exige un rescate económico para proporcionar una supuesta clave de recuperación.',
    'malware'
),
(
    'Troyano',
    'Programa malicioso que se presenta como software legítimo y que puede permitir el acceso no autorizado al sistema o el robo de información.',
    'malware'
);