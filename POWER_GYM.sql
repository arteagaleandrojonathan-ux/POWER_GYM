create database POWER_GYM;
use POWER_GYM;


-- TABLAS PRIMARIAS 
CREATE TABLE metodo_pago (
    idMetodoPago INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    Nombre VARCHAR(50) NOT NULL,
    Estado VARCHAR(10) NOT NULL DEFAULT 'ACTIVO',
    
    CONSTRAINT ck_estado_metodopago CHECK (Estado IN ('ACTIVO','INACTIVO'))
);
INSERT INTO metodo_pago (Nombre, Estado) VALUES ('Efectivo', 'ACTIVO'), 
												('Yape', 'ACTIVO');

CREATE TABLE categorias (
	idCategoria INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    Nombre VARCHAR(50) NOT NULL
);

CREATE TABLE marcas (
    idMarca INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    Nombre VARCHAR(50) NOT NULL
);

CREATE TABLE mediciones (
    idMedicion INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    Presentacion VARCHAR(50) NOT NULL,
    Capacidad VARCHAR(50) NOT NULL
);

INSERT INTO categorias (Nombre) VALUES ('Bebidas'), ('Galletas'), ('Barras');

-- Las presentaciones iniciales no pertenecen a un producto todavía.
INSERT INTO mediciones (Presentacion, Capacidad)
VALUES ('Lata', ''), ('Botella', ''), ('Botella de vidrio', ''), ('Envoltura', '');

CREATE TABLE compras (
    idCompra INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    CantidadCompraTotal INT NOT NULL,
    GastoCompraTotal DECIMAL(10,2) NOT NULL,
    FechaCompra DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    idMetodoPago INT NULL,
    
    CONSTRAINT fk_compras_metodo_pago FOREIGN KEY (idMetodoPago) REFERENCES metodo_pago(idMetodoPago),
    CONSTRAINT ck_cantidad_compras CHECK (CantidadCompraTotal >= 0),
    CONSTRAINT ck_gasto_compras CHECK (GastoCompraTotal >= 0)
);

CREATE TABLE planes (
    idPlan INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    Nombre VARCHAR(50) NOT NULL,
    DuracionDias INT NOT NULL,
    Precio DECIMAL(10,2) NOT NULL,
    Estado VARCHAR(10) NOT NULL DEFAULT 'ACTIVO',
    
    CONSTRAINT ck_estado_planes CHECK (Estado IN ('ACTIVO','INACTIVO')),
    CONSTRAINT ck_duracion_planes CHECK (DuracionDias > 0),
    CONSTRAINT ck_precio_planes CHECK (Precio >= 0)
);
insert into planes (Nombre, DuracionDias, Precio, Estado) values ('Mensual', 30, 70.00, 'ACTIVO');

CREATE TABLE clientes (
	idCliente int auto_increment primary key not null,
    Nombre varchar(50) not null,
    AP varchar (50) null,
	AM varchar (50)  null,
	Telefono varchar (10)  null
);
insert into clientes (Nombre, AP, AM, Telefono) values('Jonathan','Arteaga','Leandro','991842738'); 
insert into clientes (Nombre, AP, AM, Telefono) values('Alexandra','','',''); 
insert into clientes (Nombre, AP, AM, Telefono) values('Carlos','Zambrano','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Mayra','Garcia','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Carlos','Sr','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Luis','Tejado','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Maryori','Mora','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Esteban','Palomino','','');
insert into clientes (Nombre, AP, AM, Telefono) values('David','Leandres','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Jairo','Villu','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Richar','Paucar','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Alejandro','Almeyda','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Ailyn','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Juan','Medina','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Genesis','Yataco','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Guillermo','Peralta','',''); 
insert into clientes (Nombre, AP, AM, Telefono) values('Martin','Zambrano','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Stefany','Campos','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Jesús','Tasayco','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Guillermo','Moscaysa','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Cristian','Melo','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Glaydelin','Dua','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Jeanpier','Rodriguez','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Carla','Mendoza','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Alexander','Castillon','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Carlos','Ore','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Geydi','Pizarro','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Alejandro','Harved','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Stefano','Campos','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Isis','Meneses','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Claudia','Brawns','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Erick','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Shirley','de la Cruz','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Maryori','Yataco','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Sevillano','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Karla','Mendoza','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Pablo','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Jesus','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Fernanda','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Johan','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Hector','Belleza','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Jeriel','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Daniel','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Alvaro','','',''); 
insert into clientes (Nombre, AP, AM, Telefono) values('Yeren','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Nicolas','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Yair','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Gonzalo','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Diego','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Josue','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Piero','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Mileydi','','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Anthony','Barrios','','');
insert into clientes (Nombre, AP, AM, Telefono) values('Cristofer','Marcos','','');


-- TABLAS SECUNDARIAS
CREATE TABLE productos (
    idProducto INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    Nombre VARCHAR(100) NOT NULL,
    StockActual INT NOT NULL,
    StockMax INT NOT NULL,
    StockMin INT NOT NULL,
    Precio DECIMAL(10,2) NOT NULL,
    idMarca INT NOT NULL,
    idCategoria INT NOT NULL,
    idMedicion INT NOT NULL,
    
    CONSTRAINT ck_stockactual_pro CHECK (StockActual >= 0),
    CONSTRAINT ck_stock_minmax_pro CHECK (StockMin >= 0 AND StockMax >= StockMin),
    CONSTRAINT ck_precio_pro CHECK (Precio >= 0),
    
    CONSTRAINT fk_idmarca_pro FOREIGN KEY (idMarca) REFERENCES marcas(idMarca),
    CONSTRAINT fk_idcategoria_pro FOREIGN KEY (idCategoria) REFERENCES categorias(idCategoria),
    CONSTRAINT fk_idmedicion_pro FOREIGN KEY (idMedicion) REFERENCES mediciones(idMedicion)
);

CREATE TABLE promociones (
    idPromocion INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    Nombre VARCHAR(50) NOT NULL,
    DuracionDias INT NOT NULL,
    PrecioPromo DECIMAL(10,2) NOT NULL,
    FechaInicio DATE NOT NULL DEFAULT (CURDATE()),
    FechaFin DATE NULL,
    Estado VARCHAR(10) NOT NULL DEFAULT 'ACTIVO',
    idPlan INT NOT NULL,
    
    CONSTRAINT ck_estado_pro CHECK (Estado IN ('ACTIVO','INACTIVO')),
    CONSTRAINT ck_duracion_promo CHECK (DuracionDias > 0),
    CONSTRAINT ck_precio_promo CHECK (PrecioPromo >= 0),
    CONSTRAINT ck_fechas_promo CHECK (FechaFin IS NULL OR FechaFin >= FechaInicio),
    
    CONSTRAINT fk_idplan_pro FOREIGN KEY (idPlan) REFERENCES planes(idPlan)
);
insert into promociones (Nombre, DuracionDias, PrecioPromo, FechaFin, Estado, idPlan)
values ('Promo 3 meses', 90, 180.00, NULL, 'ACTIVO', 1);

-- TABLAS TERCIARIAS
CREATE TABLE paquete (
    idPaquete INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    PrecioPaquete DECIMAL(10,2) NOT NULL,
    CantidadesPaquete INT NOT NULL,
    idProducto INT NOT NULL,
    
    CONSTRAINT ck_precio_pa CHECK (PrecioPaquete >= 0),
    CONSTRAINT ck_cantidades_pa CHECK (CantidadesPaquete > 0),
    
    CONSTRAINT fk_idproducto_pa FOREIGN KEY (idProducto) REFERENCES productos(idProducto)
);

CREATE TABLE membresias (
    idMembresia INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    FechaInicio DATE NOT NULL,
    FechaFin DATE NOT NULL,
    Vitalicia TINYINT(1) NOT NULL DEFAULT 0,
    Precio DECIMAL(10,2) NOT NULL,
    idPlan INT NOT NULL,
    idCliente INT NOT NULL,
    idPromocion INT NULL,
    
    CONSTRAINT ck_fechas_mem CHECK (FechaFin >= FechaInicio),
    CONSTRAINT ck_precio_mem CHECK (Precio >= 0),
    
    CONSTRAINT fk_idplan_mem FOREIGN KEY (idPlan) REFERENCES planes(idPlan),
	CONSTRAINT  fk_idcliente_mem FOREIGN KEY (idCliente) REFERENCES clientes(idCliente),
    CONSTRAINT  fk_idpromocion_mem FOREIGN KEY (idPromocion) REFERENCES promociones(idPromocion)
);


-- Beneficio de acceso, exclusivo para el cliente registrado como Jonathan Arteaga Leandro.
INSERT INTO membresias (FechaInicio, FechaFin, Vitalicia, Precio, idPlan, idCliente)
SELECT CURDATE(), '9999-12-31', 1, 0, p.idPlan, c.idCliente
FROM clientes c JOIN planes p ON p.idPlan = 1 AND p.Nombre = 'Mensual'
WHERE c.idCliente = 1 AND c.Nombre = 'Jonathan' AND c.AP = 'Arteaga' AND c.AM = 'Leandro'
  AND NOT EXISTS (SELECT 1 FROM membresias m WHERE m.idCliente = c.idCliente AND m.Vitalicia = 1);

-- TABLAS QUARTEARIAS
CREATE TABLE detalle_compra (
    idDetalleCompra INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    CantidadCompraUnidad INT NOT NULL ,
    PrecioCompraUnidad DECIMAL(10,2) NOT NULL,
    idCompra INT NOT NULL,
    idProducto INT NULL,
    idPaquete INT NULL,
    
    CONSTRAINT ck_cantidad_detcompra CHECK (CantidadCompraUnidad > 0),
    CONSTRAINT ck_precio_detcompra CHECK (PrecioCompraUnidad >= 0),
    
    -- debe venir producto O paquete, nunca los dos ni ninguno
    CONSTRAINT ck_producto_o_paquete CHECK ((idProducto IS NULL) <> (idPaquete IS NULL)),
    CONSTRAINT fk_idcompra_detallecompra FOREIGN KEY (idCompra) REFERENCES compras(idCompra),
    CONSTRAINT fk_idproducto_detallecompra FOREIGN KEY (idProducto) REFERENCES productos(idProducto),
    CONSTRAINT fk_idpaquete_detallecompra FOREIGN KEY (idPaquete) REFERENCES paquete(idPaquete)
);

CREATE TABLE asistencias (
    idAsistencia INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    FechaHora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Tipo VARCHAR(10) NOT NULL,
    PrecioDia DECIMAL(10,2) NULL,
    idCliente INT NOT NULL,
    idMembresia INT NULL,
    
    CONSTRAINT ck_tipo_asis CHECK (Tipo IN ('DIA','MENSUAL')),
    
    -- DIA: sin membresia y con precio | MENSUAL: con membresia y sin precio
    CONSTRAINT ck_tipo_datos_asis CHECK (
        (Tipo = 'DIA' AND idMembresia IS NULL AND PrecioDia IS NOT NULL AND PrecioDia >= 0) OR
        (Tipo = 'MENSUAL' AND idMembresia IS NOT NULL AND PrecioDia IS NULL)
    ),
    CONSTRAINT fk_idcliente_asis  FOREIGN KEY (idCliente) REFERENCES clientes(idCliente),
    CONSTRAINT fk_idmembresia_asis FOREIGN KEY (idMembresia) REFERENCES membresias(idMembresia)
);

-- TABLAS QUINTARIAS XD

CREATE TABLE ventas (
    idVenta INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    PrecioVentaTotal DECIMAL(10,2) NOT NULL,
    CantidadVentaTotal INT NOT NULL,
    FechaVenta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Estado VARCHAR(10) NOT NULL DEFAULT 'ACTIVA',
    FechaAnulacion DATETIME NULL,
    MotivoAnulacion VARCHAR(200) NULL,
    idCliente INT NULL ,
    idAsistencia INT NULL,
    
    CONSTRAINT ck_precio_ventas CHECK (PrecioVentaTotal >= 0),
    CONSTRAINT ck_cantidad_ventas CHECK (CantidadVentaTotal >= 0),
    
    CONSTRAINT fk_idcliente_ventas FOREIGN KEY (idCliente) REFERENCES clientes(idCliente),
    CONSTRAINT fk_idasistencia_ventas FOREIGN KEY (idAsistencia) REFERENCES asistencias(idAsistencia)
);


-- TABLAS SEXTARIAS
CREATE TABLE detalle_venta (
    idDetalleVenta INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    CantidadVentaUnidad INT NOT NULL,
    PrecioVentaUnidad DECIMAL(10,2) NOT NULL,
    idVenta INT NOT NULL,
    idProducto INT NOT NULL,
    
    CONSTRAINT ck_cantidad_detventa CHECK (CantidadVentaUnidad > 0),
    CONSTRAINT ck_precio_detventa CHECK (PrecioVentaUnidad >= 0),
    
    CONSTRAINT fk_idventa_detalleventa FOREIGN KEY (idVenta) REFERENCES ventas(idVenta),
    CONSTRAINT fk_idproducto_detalleventa FOREIGN KEY (idProducto) REFERENCES productos(idProducto)
);

-- TABLAS SEVENTARIAS
CREATE TABLE pagos (
    idPago INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    NumSeguridad VARCHAR(20) NULL,
    FechaPago DATETIME NULL,
    Monto DECIMAL(10,2) NOT NULL,
    Estado VARCHAR(10) NOT NULL DEFAULT 'PAGADO',
    idMetodoPago INT NOT NULL,
    idVenta INT NULL,
    idMembresia INT NULL,
    idAsistencia INT NULL,
    
    CONSTRAINT ck_estado_pagos CHECK (Estado IN ('PAGADO','ANULADO')),
    CONSTRAINT ck_monto_pagos CHECK (Monto > 0),
    
    -- el pago debe ser de UNA sola cosa: venta, membresia o asistencia
    CONSTRAINT ck_un_destino_pagos CHECK ( (idVenta IS NOT NULL) + (idMembresia IS NOT NULL) + (idAsistencia IS NOT NULL) = 1),
    CONSTRAINT fk_idmetodopago_pagos FOREIGN KEY (idMetodoPago) REFERENCES metodo_pago(idMetodoPago),
    CONSTRAINT fk_idventa_pagos FOREIGN KEY (idVenta) REFERENCES ventas(idVenta),
    CONSTRAINT fk_idmembresia_pagos FOREIGN KEY (idMembresia) REFERENCES membresias(idMembresia),
    CONSTRAINT fk_idasistencia_pagos FOREIGN KEY (idAsistencia) REFERENCES asistencias(idAsistencia)
);