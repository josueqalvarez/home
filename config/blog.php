<?php

/*
 * Artículos del blog (contenido estático, sin base de datos).
 * Cada artículo: slug (clave), title, category, date (Y-m-d), read_time (min),
 * excerpt (tarjetas), description (meta + introducción), featured (bool),
 * sections: lista de ['id', 'title', 'blocks'] que alimenta la tabla de contenidos.
 * Tipos de bloque: p (text), h3 (text), list (items), quote (text),
 * code (filename, code), image (caption).
 */
return [
    'categories' => ['Inteligencia Artificial', 'Programación', 'Tecnología'],

    'articles' => [
        'como-funciona-un-chatbot-con-inteligencia-artificial' => [
            'title' => '¿Cómo funciona un chatbot con inteligencia artificial?',
            'category' => 'Inteligencia Artificial',
            'date' => '2025-03-14',
            'read_time' => 6,
            'featured' => true,
            'excerpt' => 'Descubre cómo los modelos de lenguaje procesan el texto, mantienen el contexto y generan respuestas coherentes en tiempo real.',
            'description' => 'Un recorrido técnico desde el procesamiento de lenguaje natural y la tokenización hasta la integración mediante APIs con modelos de lenguaje de gran escala (LLM) en producción.',
            'sections' => [
                [
                    'id' => 'arquitectura-base',
                    'title' => 'Arquitectura base: del texto plano a los vectores',
                    'blocks' => [
                        ['type' => 'p', 'text' => 'A diferencia de los sistemas basados en árboles de decisión rígidos, un chatbot moderno no busca respuestas preprogramadas mediante palabras clave exactas. Utiliza modelos de lenguaje de gran escala (LLM) entrenados para predecir la continuación más probable de una secuencia de texto.'],
                        ['type' => 'p', 'text' => 'Cuando un usuario envía un mensaje, el sistema ejecuta primero la tokenización: el texto se divide en fragmentos llamados tokens, que se convierten en identificadores numéricos y luego en vectores (embeddings) que capturan su significado semántico.'],
                        ['type' => 'quote', 'text' => 'Un modelo conversacional no comprende el lenguaje como un humano; opera sobre relaciones geométricas de alta dimensión donde la cercanía matemática equivale a similitud semántica.'],
                    ],
                ],
                [
                    'id' => 'flujo-conversacional',
                    'title' => 'El ciclo de una petición: NLP, contexto y memoria',
                    'blocks' => [
                        ['type' => 'p', 'text' => 'Para mantener una conversación fluida, el backend envía no solo la última pregunta, sino el historial reciente de la sesión. Esto se conoce como ventana de contexto.'],
                        ['type' => 'h3', 'text' => 'Roles del sistema en cada interacción'],
                        ['type' => 'list', 'items' => [
                            'System prompt: define la personalidad, las restricciones y el formato de salida del asistente.',
                            'User message: la entrada actual del usuario, sanitizada y enriquecida con datos de una base vectorial (RAG) si hace falta.',
                            'Assistant message: las respuestas previas del modelo, para preservar la coherencia del diálogo.',
                        ]],
                        ['type' => 'image', 'caption' => 'FIG 02. Pipeline de procesamiento desde la entrada del usuario hasta la respuesta inferida.'],
                    ],
                ],
                [
                    'id' => 'implementacion-api',
                    'title' => 'Implementación práctica mediante API (PHP / JSON)',
                    'blocks' => [
                        ['type' => 'p', 'text' => 'Integrar un chatbot en una aplicación web consiste en hacer una petición HTTP POST al endpoint del proveedor, adjuntando el arreglo de mensajes en formato JSON.'],
                        ['type' => 'code', 'filename' => 'chatbot_client.php', 'code' => <<<'PHP'
<?php

$endpoint = 'https://api.proveedor-ia.com/v1/chat/completions';
$apiKey   = getenv('AI_API_KEY');

$payload = [
    'model'       => 'llm-core-latest',
    'temperature' => 0.3,
    'messages'    => [
        ['role' => 'system', 'content' => 'Eres un asistente técnico conciso y preciso.'],
        ['role' => 'user',   'content' => '¿Cómo funciona la tokenización?'],
    ],
];

$ch = curl_init($endpoint);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
    ],
    CURLOPT_POSTFIELDS     => json_encode($payload),
]);

$response = json_decode(curl_exec($ch), true);
curl_close($ch);

echo $response['choices'][0]['message']['content'];
PHP],
                    ],
                ],
                [
                    'id' => 'consideraciones-produccion',
                    'title' => 'Latencia, streaming y control de alucinaciones',
                    'blocks' => [
                        ['type' => 'p', 'text' => 'En producción, esperar a que el modelo genere toda la respuesta degrada la experiencia. Server-Sent Events (SSE) permite transmitir los tokens en tiempo real a medida que se calculan.'],
                        ['type' => 'p', 'text' => 'Mantener una temperatura baja (entre 0.1 y 0.3) reduce la creatividad aleatoria del modelo y minimiza las alucinaciones en asistentes de soporte técnico o documentación.'],
                    ],
                ],
            ],
        ],

        'que-es-una-api-y-para-que-sirve' => [
            'title' => '¿Qué es una API y para qué sirve?',
            'category' => 'Programación',
            'date' => '2025-03-02',
            'read_time' => 5,
            'featured' => false,
            'excerpt' => 'Una explicación clara sobre interfaces de programación, contratos REST, intercambio de datos JSON y cómo conectan aplicaciones modernas.',
            'description' => 'Fundamentos de las interfaces de programación de aplicaciones, protocolos REST y comunicación entre servicios modernos.',
            'sections' => [
                [
                    'id' => 'que-es-una-api',
                    'title' => 'Qué es una API',
                    'blocks' => [
                        ['type' => 'p', 'text' => 'Una API (Application Programming Interface) es un contrato que define cómo dos programas se comunican entre sí: qué se puede pedir, en qué formato y qué respuesta se obtiene.'],
                        ['type' => 'list', 'items' => [
                            'Cliente: quien realiza la petición (una web, una app móvil u otro servicio).',
                            'Endpoint: la URL que expone una operación concreta.',
                            'Respuesta: normalmente JSON con un código de estado HTTP.',
                        ]],
                    ],
                ],
                [
                    'id' => 'ejemplo-rest',
                    'title' => 'Un ejemplo REST',
                    'blocks' => [
                        ['type' => 'p', 'text' => 'En una API REST cada recurso tiene su propia URL y se manipula con verbos HTTP como GET, POST, PUT y DELETE.'],
                        ['type' => 'code', 'filename' => 'respuesta.json', 'code' => <<<'JSON'
GET /api/productos/42

{
    "id": 42,
    "nombre": "Teclado mecánico",
    "precio": 89.90
}
JSON],
                        ['type' => 'image', 'caption' => 'FIG 01. Flujo de petición y respuesta entre cliente y servidor.'],
                    ],
                ],
            ],
        ],

        'cuanto-cuesta-desarrollar-un-sitio-web' => [
            'title' => '¿Cuánto cuesta desarrollar un sitio web?',
            'category' => 'Tecnología',
            'date' => '2025-02-18',
            'read_time' => 7,
            'featured' => false,
            'excerpt' => 'Desglose realista de factores que influyen en el presupuesto: diseño a medida, arquitectura backend, infraestructura y mantenimiento.',
            'description' => 'Desglose técnico de los factores que influyen en el presupuesto de un sitio web: infraestructura, diseño a medida e integraciones.',
            'sections' => [
                [
                    'id' => 'factores-de-costo',
                    'title' => 'Factores que determinan el costo',
                    'blocks' => [
                        ['type' => 'p', 'text' => 'El precio de un sitio web no depende de las páginas que tenga, sino de la complejidad de lo que debe hacer y de cuánto debe crecer.'],
                        ['type' => 'list', 'items' => [
                            'Diseño: plantilla adaptada frente a diseño totalmente a medida.',
                            'Backend: formularios, paneles de administración, pagos o integraciones.',
                            'Infraestructura: hosting, dominio, certificados y copias de seguridad.',
                        ]],
                    ],
                ],
                [
                    'id' => 'mantenimiento',
                    'title' => 'Mantenimiento y evolución',
                    'blocks' => [
                        ['type' => 'p', 'text' => 'Un sitio es un producto vivo: requiere actualizaciones de seguridad, monitoreo y mejoras continuas que conviene presupuestar desde el inicio.'],
                        ['type' => 'quote', 'text' => 'El desarrollo inicial suele ser solo una parte del costo total de propiedad.'],
                    ],
                ],
            ],
        ],
    ],
];
