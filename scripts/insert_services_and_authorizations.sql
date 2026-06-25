-- Script SQL para insertar 3 servicios médicos y 2 autorizaciones

-- 1. Insertar 3 servicios médicos en la tabla 'medical_services'
INSERT INTO medical_services (id, name, description, price, duration, status, created_at, updated_at) VALUES
(1, 'Consulta General', 'Consulta general con médico general para chequeo preventivo y valoración inicial.', 45.00, 20, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(2, 'Exámenes de Laboratorio Clínico', 'Pruebas básicas de laboratorio que incluyen hemograma completo y perfil lipídico.', 80.00, 15, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(3, 'Radiografía de Tórax', 'Estudio radiológico de tórax convencional en proyección frente y perfil.', 110.00, 25, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

-- 2. Insertar 2 autorizaciones en la tabla 'authorizations' asociadas a los servicios médicos insertados
INSERT INTO authorizations (id, nombre, apellido, documento_afiliado, medical_service_id, estado_autorizacion, created_at, updated_at) VALUES
(1, 'Carlos', 'Mendoza', '1002938475', 1, 'Aprobado', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(2, 'Diana', 'Restrepo', '1098765432', 2, 'Pendiente', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
