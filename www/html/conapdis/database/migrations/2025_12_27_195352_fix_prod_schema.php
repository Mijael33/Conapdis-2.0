<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            if (!\Schema::hasTable('act_of_compliances')) {
                \DB::statement("CREATE TABLE `act_of_compliances` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `num_acta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `date` date DEFAULT NULL,\n  `hour` time DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `expedient_id` bigint unsigned DEFAULT NULL,\n  `guide_id` bigint unsigned DEFAULT NULL,\n  `busine_id` bigint unsigned DEFAULT NULL,\n  `user_id_inspector` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `expedient_fk_8093291` (`expedient_id`),\n  KEY `guide_fk_8093354` (`guide_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('administrative_providence')) {
                \DB::statement("CREATE TABLE `administrative_providence` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `correlativo` int NOT NULL COMMENT 'correlativo de providencia administrativa',\n  `status` int NOT NULL DEFAULT '0',\n  `current_date` date NOT NULL COMMENT 'fecha de la providencia administrativa',\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `busine_id` int NOT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `administrative_providence_user_id_foreign` (`user_id`),\n  KEY `administrative_providence_busine_id_foreign` (`busine_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('alergias')) {
                \DB::statement("CREATE TABLE `alergias` (\n  `id` bigint unsigned NOT NULL,\n  `datos_menor_id` bigint unsigned NOT NULL,\n  `tipo_alergia_id` bigint unsigned NOT NULL,\n  `descripcion_especifica` text COLLATE utf8mb4_unicode_ci,\n  `requiere_epinefrina` tinyint(1) NOT NULL DEFAULT '0',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('asistencias')) {
                \DB::statement("CREATE TABLE `asistencias` (\n  `id` bigint unsigned NOT NULL,\n  `persona_id` bigint unsigned NOT NULL,\n  `tipo` enum('entrada','salida') COLLATE utf8mb4_unicode_ci NOT NULL,\n  `dispositivo_id` bigint unsigned NOT NULL,\n  `fecha_hora` datetime NOT NULL,\n  `ubicacion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('assistance_animal')) {
                \DB::statement("CREATE TABLE `assistance_animal` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('audit_logs')) {
                \DB::statement("CREATE TABLE `audit_logs` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `subject_id` bigint unsigned DEFAULT NULL,\n  `subject_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `user_id` bigint unsigned DEFAULT NULL,\n  `properties` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `host` varchar(46) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3421 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('authorized_devices')) {
                \DB::statement("CREATE TABLE `authorized_devices` (\n  `id` bigint unsigned NOT NULL,\n  `user_id` bigint unsigned NOT NULL,\n  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `device_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',\n  `last_used_at` timestamp NULL DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('banners')) {
                \DB::statement("CREATE TABLE `banners` (\n  `id` bigint unsigned NOT NULL,\n  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `description` longtext COLLATE utf8mb4_unicode_ci,\n  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `order` int NOT NULL DEFAULT '0',\n  `active` tinyint(1) NOT NULL DEFAULT '1',\n  `start_date` datetime DEFAULT NULL COMMENT 'Si necesitas programar banners para que se muestren o expiren automáticamente.',\n  `end_date` datetime DEFAULT NULL COMMENT 'Si necesitas programar banners para que se muestren o expiren automáticamente.',\n  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Si tienes distintas ubicaciones en la página (por ejemplo, \"header\", \"sidebar\").',\n  `extra_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin COMMENT 'Para almacenar configuraciones adicionales, como estilos personalizados u otros datos dinámicos',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  CONSTRAINT `banners_chk_1` CHECK (json_valid(`extra_data`))\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('blog_categories')) {
                \DB::statement("CREATE TABLE `blog_categories` (\n  `id` bigint unsigned NOT NULL,\n  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `description` text COLLATE utf8mb4_unicode_ci,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('blog_comments')) {
                \DB::statement("CREATE TABLE `blog_comments` (\n  `id` bigint unsigned NOT NULL,\n  `post_id` bigint unsigned NOT NULL,\n  `parent_id` bigint unsigned DEFAULT NULL,\n  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,\n  `is_approved` tinyint(1) NOT NULL DEFAULT '0',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('blog_post_tag')) {
                \DB::statement("CREATE TABLE `blog_post_tag` (\n  `id` bigint unsigned NOT NULL,\n  `post_id` bigint unsigned NOT NULL,\n  `tag_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('blog_posts')) {
                \DB::statement("CREATE TABLE `blog_posts` (\n  `id` bigint unsigned NOT NULL,\n  `category_id` bigint unsigned DEFAULT NULL,\n  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,\n  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `image_alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `post_date` date NOT NULL,\n  `comments_count` int NOT NULL DEFAULT '0',\n  `author` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Admin',\n  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `is_published` tinyint(1) NOT NULL DEFAULT '1',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('blog_tags')) {
                \DB::statement("CREATE TABLE `blog_tags` (\n  `id` bigint unsigned NOT NULL,\n  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('busine_status')) {
                \DB::statement("CREATE TABLE `busine_status` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('busine_status_processes')) {
                \DB::statement("CREATE TABLE `busine_status_processes` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `busine_status_id` bigint unsigned DEFAULT NULL,\n  `busine_id` bigint unsigned DEFAULT NULL,\n  `start_date` date DEFAULT NULL,\n  `end_date` date DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `busine_status_fk_620019634785` (`busine_status_id`),\n  KEY `busine_fk_93047364162` (`busine_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('busine_user')) {
                \DB::statement("CREATE TABLE `busine_user` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `user_id` bigint unsigned NOT NULL,\n  `busine_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `busine_id_fk_9998979695` (`busine_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('busines')) {
                \DB::statement("CREATE TABLE `busines` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `company_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `type_rif` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `rif` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `is_major` tinyint(1) DEFAULT '0',\n  `code_branch_office` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `branch_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `branch_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `comercial_designation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `attached_body` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `registration_date` date DEFAULT NULL,\n  `duration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `representative_legal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `email_rl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `first_name_rl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `last_name_rl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `identity_card_rl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `type_identity_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `position` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tomo` int DEFAULT NULL,\n  `folio` int DEFAULT NULL,\n  `number` int DEFAULT NULL,\n  `employer_number_ivss` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `official_gazette` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `web` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `user_type_id` bigint unsigned DEFAULT NULL,\n  `company_types_id` bigint unsigned DEFAULT NULL,\n  `expedient_id` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `user_type_fk_8000821` (`user_type_id`),\n  KEY `expedient_fk_8093162` (`expedient_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('catalogs')) {
                \DB::statement("CREATE TABLE `catalogs` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `status` tinyint(1) NOT NULL DEFAULT '1',\n  `table` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('certificados_reenvios')) {
                \DB::statement("CREATE TABLE `certificados_reenvios` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `numero_certificado` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `correo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `certificados_reenvios_numero_certificado_correo_index` (`numero_certificado`,`correo`)\n) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('certificate_abis')) {
                \DB::statement("CREATE TABLE `certificate_abis` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `date_certificate` date DEFAULT NULL,\n  `due_date` date DEFAULT NULL,\n  `number_certificate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `busine_id` bigint unsigned DEFAULT NULL,\n  `user_id_inspector_id` bigint unsigned DEFAULT NULL,\n  `status` enum('created','to_signed','signed','defeated') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('children_born_with_disabilities')) {
                \DB::statement("CREATE TABLE `children_born_with_disabilities` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `health_center_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `estado_id` int NOT NULL,\n  `municipio_id` int NOT NULL,\n  `parroquia_id` int NOT NULL,\n  `health_center_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `health_center_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `health_center_director` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tipo_cedula_id` int NOT NULL,\n  `health_center_identity_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `mother_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `mother_identity_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `mother_tipo_cedula_id` int NOT NULL,\n  `mother_has_disability` tinyint(1) NOT NULL DEFAULT '0',\n  `tipo_discapacidad_general_id` bigint unsigned NOT NULL,\n  `child_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `child_birth_date` date NOT NULL,\n  `sexo_id` int NOT NULL,\n  `child_tipo_discapacidad_general_id` bigint unsigned NOT NULL,\n  `busine_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `children_born_with_disabilities_estado_id_foreign` (`estado_id`),\n  KEY `children_born_with_disabilities_municipio_id_foreign` (`municipio_id`),\n  KEY `children_born_with_disabilities_parroquia_id_foreign` (`parroquia_id`),\n  KEY `children_born_with_disabilities_tipo_cedula_id_foreign` (`tipo_cedula_id`),\n  KEY `children_born_with_disabilities_mother_tipo_cedula_id_foreign` (`mother_tipo_cedula_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('company_notifications')) {
                \DB::statement("CREATE TABLE `company_notifications` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `user_id_fiscal` bigint unsigned NOT NULL,\n  `empresa_id` int NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `company_notifications_user_id_fiscal_foreign` (`user_id_fiscal`),\n  KEY `company_notifications_empresa_id_foreign` (`empresa_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('consultancy_cases')) {
                \DB::statement("CREATE TABLE `consultancy_cases` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `busine_id` int NOT NULL,\n  `guide_inspection_id` bigint unsigned NOT NULL,\n  `user_id` bigint unsigned NOT NULL,\n  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',\n  `observations` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `consultancy_cases_busine_id_foreign` (`busine_id`),\n  KEY `consultancy_cases_guide_inspection_id_foreign` (`guide_inspection_id`),\n  KEY `consultancy_cases_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('coordination_modules')) {
                \DB::statement("CREATE TABLE `coordination_modules` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `module_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `coordination_modules_module_id_foreign` (`module_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('coordination_workshops')) {
                \DB::statement("CREATE TABLE `coordination_workshops` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `description` text COLLATE utf8mb4_unicode_ci,\n  `hours` int DEFAULT NULL,\n  `coordination_module_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `coordination_workshops_coordination_module_id_foreign` (`coordination_module_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('disability_ofert')) {
                \DB::statement("CREATE TABLE `disability_ofert` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `ofert_id` int NOT NULL,\n  `tipo_discapacidad_general_id` int NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('document_bussines')) {
                \DB::statement("CREATE TABLE `document_bussines` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `refused_reason` text COLLATE utf8mb4_unicode_ci,\n  `registration_date` date DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `bussine_id` bigint unsigned DEFAULT NULL,\n  `document_requirement_id` bigint unsigned DEFAULT NULL,\n  `motivo` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `document_requirement_fk_8000948` (`document_requirement_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=118 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('document_requirements')) {
                \DB::statement("CREATE TABLE `document_requirements` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `is_required` tinyint(1) DEFAULT '0',\n  `is_active` tinyint(1) DEFAULT '0',\n  `visibility_in` int DEFAULT NULL,\n  `max_size_upload` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('documentation_ongs')) {
                \DB::statement("CREATE TABLE `documentation_ongs` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `ong_id` bigint unsigned NOT NULL,\n  `rif` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `acta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `documentation_ongs_ong_id_foreign` (`ong_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('email_logs')) {
                \DB::statement("CREATE TABLE `email_logs` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `message_uuid` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `message_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `subject` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `to` json NOT NULL,\n  `cc` json DEFAULT NULL,\n  `bcc` json DEFAULT NULL,\n  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sending',\n  `error` text COLLATE utf8mb4_unicode_ci,\n  `user_id` bigint unsigned DEFAULT NULL,\n  `modulo_id` bigint unsigned DEFAULT NULL,\n  `transport` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `sent_at` timestamp NULL DEFAULT NULL,\n  `failed_at` timestamp NULL DEFAULT NULL,\n  `html_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `email_logs_message_uuid_unique` (`message_uuid`),\n  KEY `email_logs_message_id_index` (`message_id`),\n  KEY `email_logs_status_index` (`status`),\n  KEY `email_logs_modulo_id_index` (`modulo_id`),\n  KEY `email_logs_sent_at_index` (`sent_at`)\n) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('evaluation_training')) {
                \DB::statement("CREATE TABLE `evaluation_training` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `formacion_id` int DEFAULT NULL,\n  `answers_precision` int DEFAULT NULL,\n  `content_development` int DEFAULT NULL,\n  `general_guindance` int DEFAULT NULL,\n  `general_organization` int DEFAULT NULL,\n  `management_resources` int DEFAULT NULL,\n  `motivation_group` int DEFAULT NULL,\n  `physical_environment` int DEFAULT NULL,\n  `precision_instruction` int DEFAULT NULL,\n  `presentation_objetive` int DEFAULT NULL,\n  `punctuality_attendance` int DEFAULT NULL,\n  `time_Activities` int DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('expedients')) {
                \DB::statement("CREATE TABLE `expedients` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `num_expedient` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `state_id` bigint unsigned DEFAULT NULL,\n  `busine_id` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('generos')) {
                \DB::statement("CREATE TABLE `generos` (\n  `id` int NOT NULL AUTO_INCREMENT,\n  `nombre` varchar(100) NOT NULL,\n  `created_by` varchar(100) NOT NULL,\n  `created_at` date DEFAULT NULL,\n  `updated_by` varchar(100) NOT NULL,\n  `updated_at` date DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`) USING BTREE,\n  KEY `id` (`id`) USING BTREE\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1");
            }
            
            if (!\Schema::hasTable('gf_action_plans')) {
                \DB::statement("CREATE TABLE `gf_action_plans` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `problem_situation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `general_objective` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `specific_objectives` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `strategies_actions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `actions_to_perform` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `target_behavior` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `observations` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `responsible` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `user_id` bigint unsigned DEFAULT NULL,\n  `gfam_pcd_advices_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_action_plans_user_id_foreign` (`user_id`),\n  KEY `gf_action_plans_gfam_pcd_advices_id_foreign` (`gfam_pcd_advices_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_balances')) {
                \DB::statement("CREATE TABLE `gf_balances` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gf_socioeconomic_id` bigint unsigned NOT NULL,\n  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'describir ingresos mensuales',\n  `type_balance` enum('income','expense') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'describir egresos mensuales',\n  `type_origin` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',\n  `monthly` double DEFAULT NULL COMMENT 'monto de ingreso o egresos',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_balances_gf_socioeconomic_id_foreign` (`gf_socioeconomic_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_etiologicals')) {
                \DB::statement("CREATE TABLE `gf_etiologicals` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gf_interview_id` bigint unsigned NOT NULL,\n  `gfam_pcd_advice_id` bigint unsigned NOT NULL,\n  `review_reporrts` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'revision de reportes',\n  `date` date DEFAULT NULL COMMENT 'fecha',\n  `specialist` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'especialista',\n  `institution` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'institucion',\n  `place` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'lugar',\n  `conclusion` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'conclusion',\n  `recommendations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'recomendaciones',\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_etiologicals_gf_interview_id_foreign` (`gf_interview_id`),\n  KEY `gf_etiologicals_gfam_pcd_advice_id_foreign` (`gfam_pcd_advice_id`),\n  KEY `gf_etiologicals_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_institutions')) {
                \DB::statement("CREATE TABLE `gf_institutions` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gfam_socio_family_id` bigint unsigned NOT NULL,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'nombre de la institucion o comunidad',\n  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `estado_id` int NOT NULL,\n  `municipio_id` int NOT NULL,\n  `parroquia_id` int NOT NULL,\n  `geographic_location` enum('rural','urbana','turistica') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `contact_person` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'persona de contacto',\n  `post` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'cargo de la persona de contacto',\n  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'telefono de la persona de contacto',\n  `child_or_adolescent` enum('child','adolescent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'niño(a) o adolescente',\n  `reason_for_Visit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'motivo de la visita',\n  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'correo de la persona de contacto',\n  `observations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'observaciones',\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_institutions_gfam_socio_family_id_foreign` (`gfam_socio_family_id`),\n  KEY `gf_institutions_estado_id_foreign` (`estado_id`),\n  KEY `gf_institutions_municipio_id_foreign` (`municipio_id`),\n  KEY `gf_institutions_parroquia_id_foreign` (`parroquia_id`),\n  KEY `gf_institutions_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_interviews')) {
                \DB::statement("CREATE TABLE `gf_interviews` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gfam_pcd_advice_id` bigint unsigned DEFAULT NULL,\n  `mom_is_caregiver` tinyint DEFAULT NULL COMMENT 'para saber si madre es cuidadora de PCD',\n  `mom_names` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `mom_birthdate` date DEFAULT NULL,\n  `mom_identity_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `mom_sexo_id` bigint unsigned DEFAULT NULL,\n  `have_discapacidad_mom` tinyint DEFAULT NULL,\n  `mom_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `mom_discapacidad_especifica_id` bigint unsigned DEFAULT NULL,\n  `mom_grade_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `dad_is_caregiver` tinyint DEFAULT NULL COMMENT 'para saber si madre es cuidadora de PCD',\n  `dad_names` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `dad_birthdate` date DEFAULT NULL,\n  `dad_identity_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `dad_sexo_id` bigint unsigned DEFAULT NULL,\n  `have_discapacidad_dad` tinyint DEFAULT NULL,\n  `dad_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `dad_discapacidad_especifica_id` bigint unsigned DEFAULT NULL,\n  `dad_grade_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `caregiver_names` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `caregiver_birthdate` date DEFAULT NULL,\n  `caregiver_identity_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `caregiver_sexo_id` bigint unsigned DEFAULT NULL,\n  `have_discapacidad_caregiver` tinyint DEFAULT NULL COMMENT 'saber si el cuidador tiene tambien discapacidad',\n  `caregiver_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `caregiver_discapacidad_especifica_id` bigint unsigned DEFAULT NULL,\n  `caregiver_grade_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `user_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_interviews_gfam_pcd_advice_id_foreign` (`gfam_pcd_advice_id`),\n  KEY `gf_interviews_mom_sexo_id_foreign` (`mom_sexo_id`),\n  KEY `gf_interviews_mom_discapacidad_id_foreign` (`mom_discapacidad_id`),\n  KEY `gf_interviews_mom_grade_discapacidad_id_foreign` (`mom_grade_discapacidad_id`),\n  KEY `gf_interviews_dad_sexo_id_foreign` (`dad_sexo_id`),\n  KEY `gf_interviews_dad_discapacidad_id_foreign` (`dad_discapacidad_id`),\n  KEY `gf_interviews_dad_grade_discapacidad_id_foreign` (`dad_grade_discapacidad_id`),\n  KEY `gf_interviews_caregiver_sexo_id_foreign` (`caregiver_sexo_id`),\n  KEY `gf_interviews_caregiver_discapacidad_id_foreign` (`caregiver_discapacidad_id`),\n  KEY `gf_interviews_caregiver_grade_discapacidad_id_foreign` (`caregiver_grade_discapacidad_id`),\n  KEY `gf_interviews_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_medical_attentions')) {
                \DB::statement("CREATE TABLE `gf_medical_attentions` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `file_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Número de Expediente',\n  `referred_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Referido por:',\n  `has_diagnosis` tinyint(1) NOT NULL COMMENT 'Diagnóstico: Sí\/No',\n  `diagnosis` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descripción del diagnóstico',\n  `reason_for_consultation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Motivo de la consulta',\n  `medical_treatment` tinyint(1) NOT NULL COMMENT 'Actualmente con tratamiento médico? Sí\/No',\n  `gf_action_plan_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_medical_attentions_gf_action_plan_id_foreign` (`gf_action_plan_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_medicals')) {
                \DB::statement("CREATE TABLE `gf_medicals` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gf_interview_id` bigint unsigned NOT NULL,\n  `gfam_pcd_advice_id` bigint unsigned NOT NULL,\n  `medical_diagnosis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'diagnostico medico',\n  `receive_medical_treatment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Recibe tratamiento médico',\n  `medical_treatment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'tratamiento médico que recibe',\n  `receive_rehabilitation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'recibe rehabilitación',\n  `place_rehabilitation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'lugar donde recibe la rehabilitacion',\n  `has_pcd_certificate` tinyint DEFAULT NULL COMMENT 'posee certificado de PCD',\n  `certificate_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `grado_discapacidad_id` bigint unsigned NOT NULL,\n  `tipo_discapacidad_general_id` bigint unsigned NOT NULL,\n  `tipo_discapacidad_especifica_id` bigint unsigned NOT NULL,\n  `background_situation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Antecedentes de la situación ',\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_medicals_gf_interview_id_foreign` (`gf_interview_id`),\n  KEY `gf_medicals_gfam_pcd_advice_id_foreign` (`gfam_pcd_advice_id`),\n  KEY `gf_medicals_grado_discapacidad_id_foreign` (`grado_discapacidad_id`),\n  KEY `gf_medicals_tipo_discapacidad_general_id_foreign` (`tipo_discapacidad_general_id`),\n  KEY `gf_medicals_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_occupational_therapies')) {
                \DB::statement("CREATE TABLE `gf_occupational_therapies` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `evaluation_date` date NOT NULL COMMENT 'Fecha',\n  `ci_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Número de Cédula',\n  `activities_of_daily_living` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Actividades de la vida diaria (Baño, vestido, alimentación)',\n  `instrumental_activities_of_daily_living` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Actividades Instrumentales de la vida diaria (cuidados de otros, manejo de dinero, limpieza del hogar, movilidad, mantenimiento de la salud)',\n  `rest_and_sleep` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Descanso y sueño',\n  `education` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Educación',\n  `work` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Trabajo',\n  `play` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Juegos',\n  `leisure` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ocio',\n  `social_participation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Participación Social',\n  `motor_skills` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Motor',\n  `sensory_perceptual_skills` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Sensorial perceptivo',\n  `emotional_regulation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Regulación Emocional',\n  `cognitive_skills` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Cognitivo',\n  `communicative_and_social_skills` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Comunicativo y Sociales',\n  `interests` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Intereses',\n  `general_observations` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Observaciones Generales',\n  `conclusions_and_recommendations` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Conclusiones y recomendaciones',\n  `gf_action_plan_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_occupational_therapies_gf_action_plan_id_foreign` (`gf_action_plan_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_psychological_evaluations')) {
                \DB::statement("CREATE TABLE `gf_psychological_evaluations` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `evaluation_date` date NOT NULL COMMENT 'Fecha',\n  `ci_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Número de Cédula',\n  `performed_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Realizado Por:',\n  `situation_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Descripción de la situación',\n  `is_pregnant` tinyint(1) NOT NULL COMMENT 'Actualmente está embarazada: Sí\/No',\n  `gestation_weeks` int DEFAULT NULL COMMENT 'Semanas de gestación',\n  `number_of_births` int DEFAULT NULL COMMENT 'N. de Partos',\n  `has_disability` tinyint(1) NOT NULL COMMENT 'Presenta Discapacidad (Sí\/No)',\n  `behavioral_history` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Antecedentes de la conducta',\n  `physical_health` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Enfermedades y\/o salud física',\n  `psychomotor_development` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Desarrollo psicomotor',\n  `sphincter_control` tinyint NOT NULL COMMENT 'Control de esfínteres (Sí\/No)',\n  `self_care_behavior` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Conducta de autocuidado',\n  `sleep` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Sueño',\n  `nutrition` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Alimentación',\n  `sexual_area` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Área sexual',\n  `family_area` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Área familiar',\n  `school_area` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Área escolar',\n  `recreational_area` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Área recreativa',\n  `social_area` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Área social',\n  `emotional_behavior` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Conducta emocional',\n  `skills_and_abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Habilidades y destrezas',\n  `observations_and_recommendations` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Observaciones y recomendaciones',\n  `gf_action_plan_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_psychological_evaluations_gf_action_plan_id_foreign` (`gf_action_plan_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_psychopedagogical_evaluations')) {
                \DB::statement("CREATE TABLE `gf_psychopedagogical_evaluations` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `evaluation_date` date NOT NULL COMMENT 'Fecha',\n  `educational_level` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Grado de instrucción',\n  `occupation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Oficio',\n  `is_studying` tinyint(1) NOT NULL COMMENT 'Estudia (Sí\/No)',\n  `educational_center` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nombre del centro educativo',\n  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ubicación',\n  `psychomotor_area` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Área psicomotora',\n  `intellectual_area` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Área intelectual',\n  `academic_area` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Área académica',\n  `reading` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Lectura',\n  `writing` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Escritura',\n  `calculation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Cálculo',\n  `language_area` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Área del lenguaje',\n  `emotional_social_area` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Área emocional-social',\n  `observations` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Observaciones',\n  `conclusions_and_recommendations` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Conclusiones y recomendaciones',\n  `gf_action_plan_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_psychopedagogical_evaluations_gf_action_plan_id_foreign` (`gf_action_plan_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_result_cases')) {
                \DB::statement("CREATE TABLE `gf_result_cases` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gf_interview_id` bigint unsigned NOT NULL,\n  `gfam_pcd_advice_id` bigint unsigned NOT NULL,\n  `is_required_team_discussion` tinyint NOT NULL COMMENT 'valida si requiere discusion por el equipo interdisciplinario',\n  `motive_interdisciplinario` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'se llena cuando marcan que no requieren discusion interdisciplinaria',\n  `conclusion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_result_cases_gf_interview_id_foreign` (`gf_interview_id`),\n  KEY `gf_result_cases_gfam_pcd_advice_id_foreign` (`gfam_pcd_advice_id`),\n  KEY `gf_result_cases_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_social_report_family_groups')) {
                \DB::statement("CREATE TABLE `gf_social_report_family_groups` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gf_social_report_id` bigint unsigned NOT NULL,\n  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `age` int NOT NULL,\n  `sexo_id` bigint unsigned NOT NULL,\n  `relationship` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `tipo_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `occupation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_social_report_family_groups_gf_social_report_id_foreign` (`gf_social_report_id`),\n  KEY `gf_social_report_family_groups_sexo_id_foreign` (`sexo_id`),\n  KEY `gf_social_report_family_groups_tipo_discapacidad_id_foreign` (`tipo_discapacidad_id`),\n  KEY `gf_social_report_family_groups_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_social_reports')) {
                \DB::statement("CREATE TABLE `gf_social_reports` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gf_interview_id` bigint unsigned NOT NULL,\n  `gfam_pcd_advice_id` bigint unsigned NOT NULL,\n  `is_required_social_report` tinyint NOT NULL COMMENT 'valida si requiere un informe social',\n  `dimensions_salud` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `dimensions_educativa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `dimensions_familiar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `dimensions_habitacional` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `dimensions_economica` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `recommendations` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_social_reports_gf_interview_id_foreign` (`gf_interview_id`),\n  KEY `gf_social_reports_gfam_pcd_advice_id_foreign` (`gfam_pcd_advice_id`),\n  KEY `gf_social_reports_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_socio_families')) {
                \DB::statement("CREATE TABLE `gf_socio_families` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gf_interview_id` bigint unsigned NOT NULL,\n  `gfam_pcd_advice_id` bigint unsigned NOT NULL,\n  `important_aspects` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'aspectos importantes a resaltar en relaciones familiares',\n  `is_required_institution` tinyint NOT NULL COMMENT 'valida si el pcd requiere ser enviado a otras instituciones',\n  `is_required_intimate_family` tinyint NOT NULL COMMENT 'valida si requiere visita al medio intimo familiar',\n  `motive` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `visit_date` date DEFAULT NULL COMMENT 'fecha de la visita',\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_socio_families_gf_interview_id_foreign` (`gf_interview_id`),\n  KEY `gf_socio_families_gfam_pcd_advice_id_foreign` (`gfam_pcd_advice_id`),\n  KEY `gf_socio_families_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_socio_family_groups')) {
                \DB::statement("CREATE TABLE `gf_socio_family_groups` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gfam_socio_family_id` bigint unsigned NOT NULL,\n  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `age` int NOT NULL,\n  `sexo_id` bigint unsigned NOT NULL,\n  `relationship` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `tipo_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `educational_level` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_socio_family_groups_gfam_socio_family_id_foreign` (`gfam_socio_family_id`),\n  KEY `gf_socio_family_groups_sexo_id_foreign` (`sexo_id`),\n  KEY `gf_socio_family_groups_tipo_discapacidad_id_foreign` (`tipo_discapacidad_id`),\n  KEY `gf_socio_family_groups_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_socioeconomics')) {
                \DB::statement("CREATE TABLE `gf_socioeconomics` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gf_interview_id` bigint unsigned NOT NULL,\n  `gfam_pcd_advice_id` bigint unsigned NOT NULL,\n  `is_required_socioeconomic_report` tinyint NOT NULL COMMENT 'valida si requiere informe socioeconomico',\n  `evaluation_date` date DEFAULT NULL COMMENT 'fecha de la evaluacion',\n  `reason_referral` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'motivo de la remision',\n  `socio_family_area` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'describir area socio familiar',\n  `socio_medical_area` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'describir area medico social',\n  `socio_economic_area` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'describir area socio economica',\n  `socio_physical_environmental` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'describir area socio economica',\n  `socio_recreation_leisure_area` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `total_income` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Total Ingresos',\n  `total_expense` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Total Egresos',\n  `conclusion` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'conclusion',\n  `recommendations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'recomendaciones',\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_socioeconomics_gf_interview_id_foreign` (`gf_interview_id`),\n  KEY `gf_socioeconomics_gfam_pcd_advice_id_foreign` (`gfam_pcd_advice_id`),\n  KEY `gf_socioeconomics_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_specialist_cases')) {
                \DB::statement("CREATE TABLE `gf_specialist_cases` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gf_result_case_id` bigint unsigned NOT NULL,\n  `gfam_pcd_advice_id` bigint unsigned DEFAULT NULL,\n  `is_attention` tinyint NOT NULL COMMENT 'valida si requiere discusion por el equipo interdisciplinario',\n  `date` date DEFAULT NULL,\n  `hour_specialist` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `specialist` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `assigned_to_user_id` bigint unsigned NOT NULL,\n  `user_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_specialist_cases_gf_result_case_id_foreign` (`gf_result_case_id`),\n  KEY `gf_specialist_cases_assigned_to_user_id_foreign` (`assigned_to_user_id`),\n  KEY `gf_specialist_cases_user_id_foreign` (`user_id`),\n  KEY `gf_specialist_cases_gfam_pcd_advice_id_foreign` (`gfam_pcd_advice_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_specialist_cases_temp')) {
                \DB::statement("CREATE TABLE `gf_specialist_cases_temp` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gf_result_case_id` bigint DEFAULT NULL,\n  `is_attention` tinyint NOT NULL DEFAULT '0',\n  `date` date DEFAULT NULL,\n  `assigned_to_user_id` bigint unsigned DEFAULT NULL,\n  `user_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_specialist_cases_temp_assigned_to_user_id_foreign` (`assigned_to_user_id`),\n  KEY `gf_specialist_cases_temp_user_id_foreign` (`user_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gf_speech_therapy_evaluations')) {
                \DB::statement("CREATE TABLE `gf_speech_therapy_evaluations` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `identification_data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Datos de Identificación (E.I)',\n  `articulation_disorders` tinyint(1) NOT NULL COMMENT 'Fallas articulatorias: Sí\/No',\n  `articulation_disorders_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Especifique:',\n  `language_development_delay` tinyint(1) NOT NULL COMMENT 'Retardo en el desarrollo del lenguaje: Sí\/No',\n  `language_development_delay_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Especifique:',\n  `language_disorders` tinyint(1) NOT NULL COMMENT 'Alteraciones del lenguaje: Sí\/No',\n  `language_disorders_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Especifique:',\n  `requires_exam` tinyint(1) NOT NULL COMMENT 'Requiere algún examen: Sí\/No',\n  `required_exam_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Especifique:',\n  `evaluation_instrument` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Instrumento de Evaluación Utilizado',\n  `results` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Resultados Obtenidos',\n  `conclusion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Conclusión',\n  `gf_action_plan_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gf_speech_therapy_evaluations_gf_action_plan_id_foreign` (`gf_action_plan_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gfam_attendances')) {
                \DB::statement("CREATE TABLE `gfam_attendances` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `birthdate` date NOT NULL,\n  `age_for_attention` int NOT NULL,\n  `identity_card` int NOT NULL,\n  `have_a_disability` tinyint NOT NULL,\n  `relatioship` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `addres` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `geographic_location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `date_of_request` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `referred_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `is_family` tinyint NOT NULL,\n  `tipo_interprete_id` int DEFAULT NULL,\n  `require_interpreter` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `sexo_id` bigint unsigned NOT NULL,\n  `grado_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `tipo_discapacidad_general_id` bigint unsigned DEFAULT NULL,\n  `tipo_discapacidad_especifica_id` bigint unsigned DEFAULT NULL,\n  `estado_id` int NOT NULL,\n  `municipio_id` int NOT NULL,\n  `parroquia_id` int NOT NULL,\n  `status` enum('abierto','cerrado','abordado','activo','inactivo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'abierto' COMMENT 'Estado del registro: abierto, cerrado, abordado, activo o inactivo',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gfam_attendances_sexo_id_foreign` (`sexo_id`),\n  KEY `gfam_attendances_grado_discapacidad_id_foreign` (`grado_discapacidad_id`),\n  KEY `gfam_attendances_tipo_discapacidad_general_id_foreign` (`tipo_discapacidad_general_id`),\n  KEY `gfam_attendances_estado_id_foreign` (`estado_id`),\n  KEY `gfam_attendances_municipio_id_foreign` (`municipio_id`),\n  KEY `gfam_attendances_parroquia_id_foreign` (`parroquia_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gfam_pcd_advices')) {
                \DB::statement("CREATE TABLE `gfam_pcd_advices` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `birthdate` date NOT NULL,\n  `age_for_attention` int NOT NULL,\n  `identity_card` int DEFAULT NULL,\n  `have_a_disability` tinyint NOT NULL,\n  `addres` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `geographic_location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `date_of_request` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `reason_for_request` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `office` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `address_institution` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `name_institution` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `education_level` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `marital_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `sexo_id` bigint unsigned NOT NULL,\n  `grado_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `tipo_discapacidad_general_id` bigint unsigned DEFAULT NULL,\n  `tipo_discapacidad_especifica_id` bigint unsigned DEFAULT NULL,\n  `estado_id` int NOT NULL,\n  `municipio_id` int NOT NULL,\n  `parroquia_id` int NOT NULL,\n  `gfam_attendance_id` bigint unsigned NOT NULL,\n  `status` enum('abierto','cerrado','abordado','activo','inactivo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'abierto' COMMENT 'Estado del registro: abierto, cerrado, abordado, activo o inactivo',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gfam_pcd_advices_sexo_id_foreign` (`sexo_id`),\n  KEY `gfam_pcd_advices_grado_discapacidad_id_foreign` (`grado_discapacidad_id`),\n  KEY `gfam_pcd_advices_tipo_discapacidad_general_id_foreign` (`tipo_discapacidad_general_id`),\n  KEY `gfam_pcd_advices_estado_id_foreign` (`estado_id`),\n  KEY `gfam_pcd_advices_municipio_id_foreign` (`municipio_id`),\n  KEY `gfam_pcd_advices_parroquia_id_foreign` (`parroquia_id`),\n  KEY `gfam_pcd_advices_gfam_attendance_id_foreign` (`gfam_attendance_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gfam_schedule_apoinments')) {
                \DB::statement("CREATE TABLE `gfam_schedule_apoinments` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `date` date NOT NULL,\n  `hour` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',\n  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `type_appoinment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `gfam_pcd_advices_id` bigint unsigned NOT NULL,\n  `social_worker_id` bigint unsigned NOT NULL COMMENT 'id del trabajador social que atenderá la cita',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `gfam_attendance_id` bigint unsigned NOT NULL,\n  PRIMARY KEY (`id`) USING BTREE,\n  KEY `FK_gfam_schedule_apoinments_gfam_pcd_advices` (`gfam_pcd_advices_id`) USING BTREE\n) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gform_attendance_certificate')) {
                \DB::statement("CREATE TABLE `gform_attendance_certificate` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gform_attendance_id` bigint unsigned NOT NULL,\n  `correlative` int NOT NULL,\n  `certificate_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gform_attendance_certificate_gform_attendance_id_foreign` (`gform_attendance_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gform_attendances')) {
                \DB::statement("CREATE TABLE `gform_attendances` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gform_training_request_id` bigint unsigned NOT NULL,\n  `identity_card` int NOT NULL,\n  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `sex_id` bigint unsigned NOT NULL,\n  `birthdate` date DEFAULT NULL,\n  `age` int DEFAULT NULL,\n  `tipo_discapacidad_id` int DEFAULT NULL,\n  `grado_discapacidad_id` int DEFAULT NULL,\n  `estado_id` int NOT NULL,\n  `workshop_id` int NOT NULL,\n  `certificate_number` int DEFAULT NULL,\n  `geographic_location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `download` int NOT NULL DEFAULT '0',\n  PRIMARY KEY (`id`),\n  KEY `gform_attendances_gform_training_request_id_foreign` (`gform_training_request_id`),\n  KEY `gform_attendances_sex_id_foreign` (`sex_id`),\n  KEY `gform_attendances_tipo_discapacidad_id_foreign` (`tipo_discapacidad_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gform_evaluation_companies')) {
                \DB::statement("CREATE TABLE `gform_evaluation_companies` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `evaluation_date` date DEFAULT NULL,\n  `denomination_of_discussion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `discussion_topic` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `punctuality_and_attendance` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `presentation_objectives` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `precision_and_clarity` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `content_development` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `resource_utilization` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `precision_in_responses` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `group_motivation` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `uptime_intended` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `organization_activity` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `physical_environment` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `general_orientations` int DEFAULT NULL COMMENT 'Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5',\n  `observations` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `gform_training_request_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gform_evaluation_companies_gform_training_request_id_foreign` (`gform_training_request_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gform_formation_requirement')) {
                \DB::statement("CREATE TABLE `gform_formation_requirement` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gform_training_request_id` bigint unsigned NOT NULL,\n  `gform_requirement_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gform_formation_requirement_gform_training_request_id_foreign` (`gform_training_request_id`),\n  KEY `gform_formation_requirement_gform_requirement_id_foreign` (`gform_requirement_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gform_request_response')) {
                \DB::statement("CREATE TABLE `gform_request_response` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `request_response` enum('aceptada','negada') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Respuesta a la Solicitud: Aceptada, Negada',\n  `confirmation_date` date DEFAULT NULL,\n  `place` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `observations` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'si la solicitud es negada debe escribir la observación del por que se nego .',\n  `attendance_list_printing` int DEFAULT NULL,\n  `participation_certificates` int DEFAULT NULL,\n  `transport` int DEFAULT NULL,\n  `logistic_support` int DEFAULT NULL,\n  `hydration` int DEFAULT NULL,\n  `breakfast` int DEFAULT NULL,\n  `lunch` int DEFAULT NULL,\n  `refreshment` int DEFAULT NULL,\n  `first_and_last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `identity_card_facilitator` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `gform_training_request_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gform_request_response_gform_training_request_id_foreign` (`gform_training_request_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gform_training_content')) {
                \DB::statement("CREATE TABLE `gform_training_content` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `workshop_id` bigint unsigned NOT NULL,\n  `module` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `objetive` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `content` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `hours` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gform_training_content_workshop_id_foreign` (`workshop_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gform_training_request')) {
                \DB::statement("CREATE TABLE `gform_training_request` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `date_request` date NOT NULL,\n  `empresa_id` int NOT NULL,\n  `workshop_id` bigint unsigned NOT NULL,\n  `responsible` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `invited_institutions` tinyint NOT NULL COMMENT 'si \/ no',\n  `name_institution` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `invited_people_number` int DEFAULT NULL COMMENT 'si la respuesta anterior es si se debe indicar el numero de personas invitadas',\n  `estado_id` int NOT NULL,\n  `municipio_id` int NOT NULL,\n  `parroquia_id` int NOT NULL,\n  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `number_of_participants` int NOT NULL,\n  `proposed_date` date DEFAULT NULL,\n  `zona` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `start_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `end_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `benchmark` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'punto de referencia',\n  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `available_download` int NOT NULL DEFAULT '0',\n  `workshop_amount` double(8,2) DEFAULT NULL,\n  `payment_proccesed` int NOT NULL DEFAULT '0' COMMENT 'este campo indicará si el pago fue aceptado por administración',\n  `observation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gform_training_request_empresa_id_foreign` (`empresa_id`),\n  KEY `gform_training_request_workshop_id_foreign` (`workshop_id`),\n  KEY `gform_training_request_estado_id_foreign` (`estado_id`),\n  KEY `gform_training_request_municipio_id_foreign` (`municipio_id`),\n  KEY `gform_training_request_parroquia_id_foreign` (`parroquia_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gform_training_requirements')) {
                \DB::statement("CREATE TABLE `gform_training_requirements` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gform_workshops')) {
                \DB::statement("CREATE TABLE `gform_workshops` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `coordination_module_id` bigint unsigned DEFAULT NULL,\n  `coordination_workshop_id` bigint unsigned DEFAULT NULL,\n  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `format` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `amount_by_participant` double(8,2) NOT NULL COMMENT 'monto por taller',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `format_reverse` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `facilitator_signature` int DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gform_workshops_coordination_module_id_foreign` (`coordination_module_id`),\n  KEY `gform_workshops_coordination_workshop_id_foreign` (`coordination_workshop_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gs_community_participations')) {
                \DB::statement("CREATE TABLE `gs_community_participations` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gs_interpreter_id` bigint unsigned NOT NULL,\n  `participate_deaf_communities` tinyint(1) NOT NULL COMMENT 'participa en una comunidad de sordos?',\n  `which_community` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'cual comunidad',\n  `time_spent` enum('horas','diario','semanal','quincenal','mensual','anual','otros') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `participate_organization_federation` tinyint(1) NOT NULL COMMENT 'participa en alguna federacion o organizacion para sordos...',\n  `name_institution` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `community_member_learning` tinyint(1) NOT NULL COMMENT 'miembro de una comunidad de aprendizaje de intepretes, tradutores etc',\n  `name_community` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `name_university` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `association_member` tinyint(1) NOT NULL COMMENT 'Es usted miembro de alguna asociación, organización, federación o movimiento de Intérpretes',\n  `name_association` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `volunteering` tinyint(1) NOT NULL,\n  `time_volunteer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `days_volunteer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gs_community_participations_gs_interpreter_id_foreign` (`gs_interpreter_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gs_interpreter_courses')) {
                \DB::statement("CREATE TABLE `gs_interpreter_courses` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gs_interpreter_id` bigint unsigned NOT NULL,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `place` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `institution` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `year_course` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gs_interpreter_courses_gs_interpreter_id_foreign` (`gs_interpreter_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gs_interpreter_educationals')) {
                \DB::statement("CREATE TABLE `gs_interpreter_educationals` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gs_interpreter_id` bigint unsigned NOT NULL,\n  `level_instruction_id` bigint unsigned NOT NULL,\n  `degree_obtained` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `year_degree` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `name_institution` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gs_interpreter_educationals_gs_interpreter_id_foreign` (`gs_interpreter_id`),\n  KEY `gs_interpreter_educationals_level_instruction_id_foreign` (`level_instruction_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gs_interpreter_employments')) {
                \DB::statement("CREATE TABLE `gs_interpreter_employments` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gs_interpreter_id` bigint unsigned NOT NULL,\n  `status` enum('activo','inactivo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `work_situation` enum('formal','informal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `institution` enum('publica','privada','mixta','a_destajo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `is_working_interpreter` enum('usuario_lsv','interprete_lsv','guia_interprete','guia_vidente','traductor','no_aplica') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `institution_work` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `contexts_performed` enum('educativo','judicial','salud','comunicacion_social','cultural','religioso','deportivo','comunitario') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `canal_tv` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `position_held` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `time_service` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `has_functions_interpreter` tinyint(1) NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gs_interpreter_employments_gs_interpreter_id_foreign` (`gs_interpreter_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gs_interpreter_performances')) {
                \DB::statement("CREATE TABLE `gs_interpreter_performances` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gs_interpreter_id` bigint unsigned NOT NULL,\n  `have_been_certified` tinyint(1) NOT NULL,\n  `level_reached` enum('consolidado','iniciado','avanzado','intermedio','guia_interprete','traductor') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `organization_awarded_certificate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'organización_que_obtuvo_certificado',\n  `number_certificate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `issue_date` date DEFAULT NULL,\n  `vocational_training` tinyint(1) NOT NULL COMMENT 'capacitación_vocacional',\n  `alphabetic_systems` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `no_alphabetic_systems` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `oral_language_systems` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `contexts_played` enum('educativo','judicial','salud','comunicacion_social','cultural','religioso','deportivo','comunitario') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'contexto desempeñado',\n  `experience_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'tiempo_de_experiencia',\n  `how_learn` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'como aprendio',\n  `other_language` tinyint(1) DEFAULT NULL COMMENT 'otro_idioma',\n  `which_language` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'que idioma',\n  `sign_language_other_country` tinyint(1) DEFAULT NULL COMMENT 'lenguaje_de_señas_otro_país',\n  `which_language_sign` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'qué_idioma_de_señas',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `trades_performed` json DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gs_interpreter_performances_gs_interpreter_id_foreign` (`gs_interpreter_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gs_interpreter_references')) {
                \DB::statement("CREATE TABLE `gs_interpreter_references` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `gs_interpreter_id` bigint unsigned NOT NULL,\n  `identity_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `full_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `contact` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `gs_interpreter_references_gs_interpreter_id_foreign` (`gs_interpreter_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('gs_interpreters')) {
                \DB::statement("CREATE TABLE `gs_interpreters` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `document_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `identity_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `sex` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `date_of_birth` date NOT NULL,\n  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `homeland_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `phone_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `phone_2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone_3` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `twitter` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `instagram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `estado_id` int NOT NULL,\n  `municipio_id` int NOT NULL,\n  `parroquia_id` int NOT NULL,\n  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `geographic_location` enum('rural','urbana','turistica','otro') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `type_interprete_id` bigint unsigned NOT NULL,\n  `date_register` date NOT NULL,\n  `have_discapacity` tinyint(1) NOT NULL,\n  `number_certificate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tipo_discapacidad_id` int DEFAULT NULL,\n  `grado_discapacidad_id` bigint unsigned DEFAULT NULL,\n  `technical_help` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `approved` int DEFAULT '0',\n  `have_ayuda_tecnica` tinyint(1) DEFAULT NULL,\n  `have_family_discapacity` tinyint(1) NOT NULL,\n  `relationship` enum('hermano','tio','abuelo','otro') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `gs_interpreters_identity_card_unique` (`identity_card`),\n  UNIQUE KEY `gs_interpreters_email_unique` (`email`),\n  KEY `gs_interpreters_estado_id_foreign` (`estado_id`),\n  KEY `gs_interpreters_municipio_id_foreign` (`municipio_id`),\n  KEY `gs_interpreters_parroquia_id_foreign` (`parroquia_id`),\n  KEY `gs_interpreters_type_interprete_id_foreign` (`type_interprete_id`),\n  KEY `gs_interpreters_tipo_discapacidad_id_foreign` (`tipo_discapacidad_id`),\n  KEY `gs_interpreters_grado_discapacidad_id_foreign` (`grado_discapacidad_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=119 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('guide_accessibility_reqs')) {
                \DB::statement("CREATE TABLE `guide_accessibility_reqs` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `aceras_salientes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `rampas_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `ancho_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `pendiente_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `modificacion_pavimento_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `franjas_de_paso_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tapas_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `plataforma_de_descanso_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `modificaciones_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `edificaciones_senales` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `simbolo_internacional_senalizacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `estacionamientos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_planta_baja` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_pb_vertical` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_pasillos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `del_ancho_en_pasillos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_la_superficie_en_los_pisos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_escaleras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `del_ancho_en_escaleras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `pasamanos_en_escaleras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_barandas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_puertas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_puntos_de_control` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_ascensores` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_servicios_sanitarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `senalizacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lavamanos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `barra_de_sosten` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `accesorios_sanitarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `excusado_bano_publico` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `urinarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `duchas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `altura_cerradura_ventanas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tomas_electricidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `rampas_plazas_parques` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `juntas_rampas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `bancos_en_plaza` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lugar_de_esparcimiento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lugares_silla_rueda_vision` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `participacion_discapacidad_deporte` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `participacion_discapacidad_cultural` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `turismo_accesible` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `pictogramas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `puestos_adaptados_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `entradas_directas_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `traslado_ayudas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `simbolo_internacional` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `mensajes_promueven_respeto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_servicios_inclusion_auditiva` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `programacion_tv` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `animales_asistencia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `garantia_derecho_educacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `niveles_de_modalidad_formacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tres_por_ciento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `cumple_programas_servicios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `guide_inspection_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `cartel_referencia_estacionamiento` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('guide_accessibility_reqs_old')) {
                \DB::statement("CREATE TABLE `guide_accessibility_reqs_old` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `aceras_salientes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `rampas_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `edificaciones_senales` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `simbolo_internacional_senalizacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `estacionamientos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_planta_baja` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_pb_vertical` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_pasillos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_escaleras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `de_las_barandas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_puertas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_puntos_de_control` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_ascensores` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_servicios_sanitarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `senalizacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lavamanos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `barra_de_sosten` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `accesorios_sanitarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `excusado_bano_publico` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `urinarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `duchas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `altura_cerradura_ventanas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tomas_electricidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lugar_de_esparcimiento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lugares_psr` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `guide_inspection_id` bigint unsigned DEFAULT NULL,\n  `lugares_silla_rueda_vision` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `participacion_discapacidad_deporte` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `participacion_discapacidad_cultural` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `turismo_accesible` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `puestos_adaptados_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `entradas_directas_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `espacio_traslado_ayudas_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `simbolo_placa_autoridad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `mensajes_promueven_respeto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_animales_asistencia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_servicios_inclusion_auditiva` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `programacion_tv_campanas_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `garantia_derecho_educacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `niveles_de_modalidad_formacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tres_por_ciento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `cumple_programas_servicios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `guide_inspection_fk_8090191` (`guide_inspection_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('guide_inspections')) {
                \DB::statement("CREATE TABLE `guide_inspections` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `num_guia` int DEFAULT NULL,\n  `nomenclature` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `date_inspection` date DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `inspection_unit_id` bigint unsigned DEFAULT NULL,\n  `inspection_request_id` bigint unsigned DEFAULT NULL,\n  `user_id` bigint unsigned DEFAULT NULL,\n  `busine_id` bigint unsigned DEFAULT NULL,\n  `expedient_id` bigint unsigned DEFAULT NULL,\n  `occupation_type_id` bigint unsigned DEFAULT NULL,\n  `position_id` bigint unsigned DEFAULT NULL,\n  `name_admin_designe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `last_name_admin_designe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `identity_card_admin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone_admin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `prefix_admin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `email_admin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `people_disabilities` int DEFAULT NULL,\n  `type_inspection` enum('inicial','reinspeccion') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inicial',\n  `parent_id` bigint unsigned DEFAULT NULL,\n  `status` enum('en_proceso','completada','remitido_consultoria') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en_proceso',\n  PRIMARY KEY (`id`),\n  KEY `inspection_unit_fk_8090138` (`inspection_unit_id`),\n  KEY `inspection_request_fk_8090139` (`inspection_request_id`),\n  KEY `expedient_fk_335569871100` (`expedient_id`),\n  KEY `occupation_type_id_fk_1059863172` (`occupation_type_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('guide_observations')) {
                \DB::statement("CREATE TABLE `guide_observations` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `guide_inspection_id` bigint unsigned DEFAULT NULL,\n  `user_id` bigint unsigned DEFAULT NULL,\n  `date_observation` date DEFAULT NULL,\n  `observation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `fecha_suspension` date DEFAULT NULL,\n  `hora_suspension` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `motivos_suspension` text COLLATE utf8mb4_unicode_ci,\n  `observaciones_suspension` text COLLATE utf8mb4_unicode_ci,\n  PRIMARY KEY (`id`),\n  KEY `guide_inspection_fk_8090400` (`guide_inspection_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('guide_preferential_attentions')) {
                \DB::statement("CREATE TABLE `guide_preferential_attentions` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `pleno_acceso` tinyint(1) DEFAULT '0',\n  `buen_trato` tinyint(1) DEFAULT '0',\n  `debida_informacion` tinyint(1) DEFAULT '0',\n  `agilidad_en_los_tramites` tinyint(1) DEFAULT '0',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `guide_inspection_id` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `guide_inspection_fk_8090305` (`guide_inspection_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('guide_worker_registrations')) {
                \DB::statement("CREATE TABLE `guide_worker_registrations` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `periodo_id` int NOT NULL,\n  `ha_informado_conapdis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `ultimo_periodo_inf` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `constancia_primer_sem` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `date_primer_sem` date DEFAULT NULL,\n  `constancia_segundo_sem` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `date_segundo_sem` date DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `guide_inspection_id` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `guide_inspection_fk_8090306` (`guide_inspection_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('guidelabor_insertions')) {
                \DB::statement("CREATE TABLE `guidelabor_insertions` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `ejecutivos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `empleados` int DEFAULT NULL,\n  `obreros` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `total_nomina` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_20_a_39` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_40_a_59` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_60_a_79` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_80_a_99` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_100_a_119` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `supera_num_119` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `ley_trabajadores` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `guide_inspection_id` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `guide_inspection_fk_8090190` (`guide_inspection_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('help_ong')) {
                \DB::statement("CREATE TABLE `help_ong` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `ong_id` bigint unsigned NOT NULL,\n  `tipo_ayuda_tecnica_id` int NOT NULL,\n  `help_id` bigint unsigned DEFAULT NULL,\n  `help_specific_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `help_ong_ong_id_foreign` (`ong_id`),\n  KEY `help_ong_help_id_foreign` (`help_id`),\n  KEY `help_ong_help_specific_id_foreign` (`help_specific_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('help_specifics')) {
                \DB::statement("CREATE TABLE `help_specifics` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `help_id` bigint unsigned NOT NULL,\n  `status` enum('ACTIVO','INACTIVO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `help_specific_help_id_foreign` (`help_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('helps')) {
                \DB::statement("CREATE TABLE `helps` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `status` enum('ACTIVO','INACTIVO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('inspeccion_units')) {
                \DB::statement("CREATE TABLE `inspeccion_units` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `providence_administrative` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `providence_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `coordinator_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `type_unit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `country_id` bigint unsigned DEFAULT NULL,\n  `state_id` bigint unsigned DEFAULT NULL,\n  `municipality_id` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('inspection_request_user')) {
                \DB::statement("CREATE TABLE `inspection_request_user` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `inspection_request_id` bigint unsigned DEFAULT NULL,\n  `user_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `date_inspection` date DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `inspection_request_fk_93047364155` (`inspection_request_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('inspection_requests')) {
                \DB::statement("CREATE TABLE `inspection_requests` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `payroll_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `file_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `date` date DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `bussine_id` bigint unsigned DEFAULT NULL,\n  `expedient_id` bigint unsigned DEFAULT NULL,\n  `country_id` bigint unsigned DEFAULT NULL,\n  `state_id` bigint unsigned DEFAULT NULL,\n  `municipality_id` bigint unsigned DEFAULT NULL,\n  `parishe_id` bigint unsigned DEFAULT NULL,\n  `inspection_unit_id` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `expedient_fk_99663300147521` (`expedient_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('level_instructions')) {
                \DB::statement("CREATE TABLE `level_instructions` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('lsv_interpreter')) {
                \DB::statement("CREATE TABLE `lsv_interpreter` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `full_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `identity_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `interpreter_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `has_disability` tinyint(1) NOT NULL DEFAULT '0',\n  `tipo_discapacidad_general_id` bigint unsigned NOT NULL,\n  `accrediting_institute` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `busine_id` int DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `lsv_interpreter_tipo_discapacidad_general_id_foreign` (`tipo_discapacidad_general_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('media')) {
                \DB::statement("CREATE TABLE `media` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `model_id` bigint unsigned NOT NULL,\n  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `collection_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `file_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `mime_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `disk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `conversions_disk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `size` bigint unsigned NOT NULL,\n  `manipulations` json NOT NULL,\n  `custom_properties` json NOT NULL,\n  `generated_conversions` json NOT NULL,\n  `responsive_images` json NOT NULL,\n  `order_column` int unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `media_uuid_unique` (`uuid`),\n  KEY `media_model_type_model_id_index` (`model_type`,`model_id`),\n  KEY `media_order_column_index` (`order_column`)\n) ENGINE=InnoDB AUTO_INCREMENT=118 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('menu_items')) {
                \DB::statement("CREATE TABLE `menu_items` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `open_in_new_tab` tinyint(1) NOT NULL DEFAULT '0',\n  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `order` int NOT NULL DEFAULT '0',\n  `active` tinyint(1) NOT NULL DEFAULT '1',\n  `permissions` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `roles` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `parent_id` bigint unsigned DEFAULT NULL,\n  `menu_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `menu_items_parent_id_foreign` (`parent_id`),\n  KEY `menu_items_menu_id_foreign` (`menu_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('menus')) {
                \DB::statement("CREATE TABLE `menus` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('migrations')) {
                \DB::statement("CREATE TABLE `migrations` (\n  `id` int unsigned NOT NULL AUTO_INCREMENT,\n  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `batch` int NOT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=582 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('model_has_permissions')) {
                \DB::statement("CREATE TABLE `model_has_permissions` (\n  `permission_id` bigint unsigned NOT NULL,\n  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `model_id` bigint unsigned NOT NULL,\n  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),\n  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('model_has_roles')) {
                \DB::statement("CREATE TABLE `model_has_roles` (\n  `role_id` bigint unsigned NOT NULL,\n  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `model_id` bigint unsigned NOT NULL,\n  PRIMARY KEY (`role_id`,`model_id`,`model_type`),\n  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('modulos')) {
                \DB::statement("CREATE TABLE `modulos` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `gerencia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('notifications')) {
                \DB::statement("CREATE TABLE `notifications` (\n  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `notifiable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `notifiable_id` bigint unsigned NOT NULL,\n  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `read_at` timestamp NULL DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('occupation_types')) {
                \DB::statement("CREATE TABLE `occupation_types` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('oferts')) {
                \DB::statement("CREATE TABLE `oferts` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `empresa_id` int NOT NULL,\n  `fecha` date NOT NULL,\n  `ofert_position_id` bigint unsigned NOT NULL,\n  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `requirements` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `benefits` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `quantity` int NOT NULL,\n  `quantity_vacante_tem` int NOT NULL,\n  `ofert_profession_id` bigint unsigned NOT NULL,\n  `experience` int NOT NULL,\n  `status` enum('activa','inactiva') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `oferts_empresa_id_foreign` (`empresa_id`),\n  KEY `oferts_ofert_profession_id_foreign` (`ofert_profession_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('oferts_positions')) {
                \DB::statement("CREATE TABLE `oferts_positions` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('oferts_postulations')) {
                \DB::statement("CREATE TABLE `oferts_postulations` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `user_id` bigint unsigned NOT NULL,\n  `ofert_id` bigint unsigned NOT NULL,\n  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',\n  `rejection_reason` text COLLATE utf8mb4_unicode_ci,\n  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `oferts_postulations_user_id_ofert_id_unique` (`user_id`,`ofert_id`),\n  UNIQUE KEY `ofert_postulations_ofert_user_unique` (`ofert_id`,`user_id`),\n  KEY `oferts_postulations_ofert_id_foreign` (`ofert_id`),\n  KEY `oferts_postulations_status_index` (`status`)\n) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('oferts_profession')) {
                \DB::statement("CREATE TABLE `oferts_profession` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('ong')) {
                \DB::statement("CREATE TABLE `ong` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `type_rif_id` int NOT NULL,\n  `tipo_organizacion_social_id` bigint unsigned DEFAULT NULL,\n  `rif` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `official_gazette` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `object` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `company_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `state_id` int NOT NULL,\n  `municipality_id` int NOT NULL,\n  `parishe_id` int NOT NULL,\n  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `phone_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone_2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `took` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `folio` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `year` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `ong_state_id_foreign` (`state_id`),\n  KEY `ong_municipality_id_foreign` (`municipality_id`),\n  KEY `ong_parishe_id_foreign` (`parishe_id`),\n  KEY `ong_tipo_organizacion_social_id_foreign` (`tipo_organizacion_social_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('ong_beneficiary')) {
                \DB::statement("CREATE TABLE `ong_beneficiary` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `ong_id` bigint unsigned NOT NULL,\n  `identity_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `sex_id` bigint unsigned DEFAULT NULL,\n  `birthdate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone_2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tipo_discapacidad_general_id` bigint unsigned DEFAULT NULL,\n  `certificate_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `technical_help_id` int DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `ong_beneficiary_ong_id_foreign` (`ong_id`),\n  KEY `ong_beneficiary_sex_id_foreign` (`sex_id`),\n  KEY `ong_beneficiary_tipo_discapacidad_general_id_foreign` (`tipo_discapacidad_general_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('ong_responsible')) {
                \DB::statement("CREATE TABLE `ong_responsible` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `ong_id` bigint unsigned NOT NULL,\n  `full_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `identity_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone_2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `ong_responsible_ong_id_foreign` (`ong_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('ordering_accessibilities')) {
                \DB::statement("CREATE TABLE `ordering_accessibilities` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `access_711` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_712` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_713` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_714` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_715` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_716` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_717` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_718` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_721` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_722` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_731` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_732` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_741` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_742` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_743` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_744` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_745` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `access_746` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_747` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_748` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_749` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_7410` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_7411` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_7412` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74121` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74122` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74123` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74124` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74125` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74126` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74127` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74131` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74132` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74133` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74134` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74141` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74142` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74143` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74152` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `access_74153` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `pictograma` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1=si, 2=no, 0=n\/a',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `guide_inspection_id` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `guide_inspection_fk_5047315699944` (`guide_inspection_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('ordering_ballots')) {
                \DB::statement("CREATE TABLE `ordering_ballots` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `num_boleta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `hour` time DEFAULT NULL,\n  `date` date DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `expedient_id` bigint unsigned DEFAULT NULL,\n  `guide_id` bigint unsigned DEFAULT NULL,\n  `busine_id` bigint unsigned DEFAULT NULL,\n  `user_id_inspector` bigint unsigned DEFAULT NULL,\n  `time_lapses` int DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `expedient_fk_8093349` (`expedient_id`),\n  KEY `guide_fk_8093350` (`guide_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('ordering_ballots_details')) {
                \DB::statement("CREATE TABLE `ordering_ballots_details` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `aceras_salientes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `rampas_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `ancho_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `pendiente_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `modificacion_pavimento_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `franjas_de_paso_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tapas_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `plataforma_de_descanso_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `modificaciones_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `edificaciones_senales` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `simbolo_internacional_senalizacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `estacionamientos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_planta_baja` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_pb_vertical` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_pasillos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `del_ancho_en_pasillos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_la_superficie_en_los_pisos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_escaleras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `del_ancho_en_escaleras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `pasamanos_en_escaleras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_barandas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_puertas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_puntos_de_control` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_ascensores` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_servicios_sanitarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `senalizacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lavamanos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `barra_de_sosten` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `accesorios_sanitarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `excusado_bano_publico` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `urinarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `duchas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `altura_cerradura_ventanas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tomas_electricidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `rampas_plazas_parques` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `juntas_rampas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `bancos_en_plaza` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lugar_de_esparcimiento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lugares_silla_rueda_vision` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `participacion_discapacidad_deporte` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `participacion_discapacidad_cultural` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `turismo_accesible` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `pictogramas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `puestos_adaptados_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `entradas_directas_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `traslado_ayudas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `simbolo_internacional` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `mensajes_promueven_respeto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_servicios_inclusion_auditiva` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `programacion_tv` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `animales_asistencia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `garantia_derecho_educacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `niveles_de_modalidad_formacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tres_por_ciento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `cumple_programas_servicios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `guide_inspection_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `cartel_referencia_estacionamiento` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('ordering_details')) {
                \DB::statement("CREATE TABLE `ordering_details` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `aceras_salientes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `rampas_en_aceras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `edificaciones_senales` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `simbolo_internacional_senalizacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `estacionamientos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_planta_baja` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_pb_vertical` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_pasillos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_escaleras` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_barandas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_las_puertas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_puntos_de_control` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_ascensores` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `de_los_servicios_sanitarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `senalizacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lavamanos` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `barra_de_sosten` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `accesorios_sanitarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `excusado_bano_publico` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `urinarios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `duchas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `altura_cerradura_ventanas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tomas_electricidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lugar_de_esparcimiento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `guide_inspection_id` bigint unsigned DEFAULT NULL,\n  `lugares_psr` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `lugares_silla_rueda_vision` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `participacion_discapacidad_deporte` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `participacion_discapacidad_cultural` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `turismo_accesible` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `puestos_adaptados_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `entradas_directas_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `espacio_traslado_ayudas_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `simbolo_placa_autoridad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `mensajes_promueven_respeto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_animales_asistencia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `acceso_servicios_inclusion_auditiva` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `programacion_tv_campanas_discapacidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `garantia_derecho_educacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `niveles_de_modalidad_formacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tres_por_ciento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `cumple_programas_servicios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('ortesis')) {
                \DB::statement("CREATE TABLE `ortesis` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('ortesis_laboratories')) {
                \DB::statement("CREATE TABLE `ortesis_laboratories` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `laboratory_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `laboratory_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `estado_id` int NOT NULL,\n  `municipio_id` int NOT NULL,\n  `parroquia_id` int NOT NULL,\n  `laboratory_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tipo_protesis_id` int DEFAULT NULL,\n  `beneficiary_identity_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `busine_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `ortesis_laboratories_estado_id_foreign` (`estado_id`),\n  KEY `ortesis_laboratories_municipio_id_foreign` (`municipio_id`),\n  KEY `ortesis_laboratories_parroquia_id_foreign` (`parroquia_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('ortesis_protesis')) {
                \DB::statement("CREATE TABLE `ortesis_protesis` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `company_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `tipo` enum('fabricante','distribuidor','proveedor') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `tipo_protesis_id` int DEFAULT NULL,\n  `tipo_ortesis_id` int DEFAULT NULL,\n  `otros` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `busine_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('payments')) {
                \DB::statement("CREATE TABLE `payments` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `payable_id` bigint unsigned DEFAULT NULL COMMENT 'ID polimórfico: sanctioning_tickets o gform_training_request',\n  `payable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tipo polimórfico: App\\\\Models\\\\SanctioningTicket o App\\\\Models\\\\GformTrainingRequest',\n  `module_id` bigint unsigned DEFAULT NULL,\n  `amount` decimal(10,2) NOT NULL,\n  `remaining_amount` decimal(15,2) NOT NULL DEFAULT '0.00',\n  `status` enum('pending','partial','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',\n  `concept` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `bank_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `method_payment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `capture` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `banco_orig` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `fecha_movimiento` date DEFAULT NULL,\n  `hora_movimiento` time DEFAULT NULL,\n  `nro_referencia` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone_orig` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `phone_dest` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `status_payment_mobile` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `descripcion` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `refpk` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `payments_refpk_unique` (`refpk`),\n  KEY `payments_module_id_foreign` (`module_id`),\n  KEY `payments_payable_id_payable_type_index` (`payable_id`,`payable_type`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('pcd_academic_records')) {
                \DB::statement("CREATE TABLE `pcd_academic_records` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `pcd_cv_id` bigint unsigned NOT NULL,\n  `level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `degree_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `start_date` date DEFAULT NULL,\n  `end_date` date DEFAULT NULL,\n  `in_progress` tinyint(1) NOT NULL DEFAULT '0',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `pcd_academic_cv_idx` (`pcd_cv_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('pcd_courses')) {
                \DB::statement("CREATE TABLE `pcd_courses` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `pcd_cv_id` bigint unsigned NOT NULL,\n  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `duration` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `has_certificate` tinyint(1) NOT NULL DEFAULT '0',\n  `certificate_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `pcd_courses_cv_idx` (`pcd_cv_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('pcd_cvs')) {
                \DB::statement("CREATE TABLE `pcd_cvs` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `personas_discapacidad_id` int NOT NULL,\n  `headline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `about` text COLLATE utf8mb4_unicode_ci,\n  `skills_summary` text COLLATE utf8mb4_unicode_ci,\n  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `attached_pdf_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `pcd_cvs_persona_idx` (`personas_discapacidad_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('pcd_languages')) {
                \DB::statement("CREATE TABLE `pcd_languages` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `pcd_cv_id` bigint unsigned NOT NULL,\n  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `pcd_languages_pcd_cv_id_foreign` (`pcd_cv_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('pcd_references')) {
                \DB::statement("CREATE TABLE `pcd_references` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `pcd_cv_id` bigint unsigned NOT NULL,\n  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `relationship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `pcd_references_cv_idx` (`pcd_cv_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('pcd_skills')) {
                \DB::statement("CREATE TABLE `pcd_skills` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `pcd_cv_id` bigint unsigned NOT NULL,\n  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `proficiency` tinyint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `pcd_skills_cv_idx` (`pcd_cv_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('pcd_work_experiences')) {
                \DB::statement("CREATE TABLE `pcd_work_experiences` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `pcd_cv_id` bigint unsigned NOT NULL,\n  `company` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `description` text COLLATE utf8mb4_unicode_ci,\n  `start_date` date DEFAULT NULL,\n  `end_date` date DEFAULT NULL,\n  `current` tinyint(1) NOT NULL DEFAULT '0',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `pcd_work_cv_idx` (`pcd_cv_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('pending_payments')) {
                \DB::statement("CREATE TABLE `pending_payments` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `busine_id` int NOT NULL,\n  `module_id` bigint unsigned DEFAULT NULL,\n  `payable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `payable_id` bigint unsigned NOT NULL,\n  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `amount` decimal(12,2) NOT NULL,\n  `remaining_times` int NOT NULL DEFAULT '0',\n  `status` enum('pending','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `pending_payments_busine_id_foreign` (`busine_id`),\n  KEY `pending_payments_module_id_foreign` (`module_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('permission_role')) {
                \DB::statement("CREATE TABLE `permission_role` (\n  `role_id` bigint unsigned NOT NULL,\n  `permission_id` bigint unsigned NOT NULL,\n  KEY `role_id_fk_7953164` (`role_id`),\n  KEY `permission_id_fk_7953164` (`permission_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('permissions')) {
                \DB::statement("CREATE TABLE `permissions` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `guard_name` (`guard_name`,`name`) USING BTREE\n) ENGINE=InnoDB AUTO_INCREMENT=238 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('personadiscapacidad_asistencia_animales')) {
                \DB::statement("CREATE TABLE `personadiscapacidad_asistencia_animales` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `personadiscapacidadId` int unsigned NOT NULL,\n  `assistance_animal_id` int unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `pcd_animal_unique` (`personadiscapacidadId`,`assistance_animal_id`),\n  KEY `pcd_asst_animals_pcd_idx` (`personadiscapacidadId`),\n  KEY `pcd_asst_animals_animal_idx` (`assistance_animal_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('personal_access_tokens')) {
                \DB::statement("CREATE TABLE `personal_access_tokens` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `tokenable_id` bigint unsigned NOT NULL,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `last_used_at` timestamp NULL DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),\n  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=550 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('personas_discapacidad_documentos')) {
                \DB::statement("CREATE TABLE `personas_discapacidad_documentos` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `personadiscapacidad_id` int unsigned NOT NULL,\n  `tipo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `ruta` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `tamano` int unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `pcd_docs_idx` (`personadiscapacidad_id`,`tipo`)\n) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('position_representative_legal')) {
                \DB::statement("CREATE TABLE `position_representative_legal` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('presidenta_activity_logs')) {
                \DB::statement("CREATE TABLE `presidenta_activity_logs` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `user_id` bigint unsigned NOT NULL,\n  `method` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `route_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `url` text COLLATE utf8mb4_unicode_ci,\n  `ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `user_agent` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `payload` text COLLATE utf8mb4_unicode_ci,\n  `status_code` int DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `presidenta_activity_logs_user_id_created_at_index` (`user_id`,`created_at`)\n) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('protesis')) {
                \DB::statement("CREATE TABLE `protesis` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('qa_messages')) {
                \DB::statement("CREATE TABLE `qa_messages` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `topic_id` bigint unsigned NOT NULL,\n  `sender_id` bigint unsigned NOT NULL,\n  `read_at` timestamp NULL DEFAULT NULL,\n  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('qa_topics')) {
                \DB::statement("CREATE TABLE `qa_topics` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `creator_id` bigint unsigned NOT NULL,\n  `receiver_id` bigint unsigned NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('relationships')) {
                \DB::statement("CREATE TABLE `relationships` (\n  `id` int NOT NULL AUTO_INCREMENT,\n  `name` varchar(50) DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci");
            }
            
            if (!\Schema::hasTable('reportes_columnas_indexadas')) {
                \DB::statement("CREATE TABLE `reportes_columnas_indexadas` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `report_id` bigint unsigned NOT NULL,\n  `columna` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `alias` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `tipo_dato` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `es_filtro_rapido` tinyint(1) NOT NULL DEFAULT '0',\n  `created_by` int DEFAULT NULL,\n  `updated_by` int DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `reportes_columnas_indexadas_report_id_foreign` (`report_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('reports')) {
                \DB::statement("CREATE TABLE `reports` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `description` text COLLATE utf8mb4_unicode_ci,\n  `main_table` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `selected_columns` json DEFAULT NULL,\n  `joins` json DEFAULT NULL,\n  `default_filters` json DEFAULT NULL,\n  `default_sort_by` json DEFAULT NULL,\n  `modulo_id` bigint unsigned NOT NULL,\n  `is_active` tinyint(1) NOT NULL DEFAULT '1',\n  `is_sql` tinyint(1) NOT NULL DEFAULT '0',\n  `custom_sql` longtext COLLATE utf8mb4_unicode_ci,\n  `sql_parameters` json DEFAULT NULL,\n  `sql_description` text COLLATE utf8mb4_unicode_ci,\n  `created_by` bigint unsigned DEFAULT NULL,\n  `updated_by` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `reports_modulo_id_foreign` (`modulo_id`),\n  KEY `reports_created_by_foreign` (`created_by`),\n  KEY `reports_updated_by_foreign` (`updated_by`)\n) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('role_has_permissions')) {
                \DB::statement("CREATE TABLE `role_has_permissions` (\n  `permission_id` bigint unsigned NOT NULL,\n  `role_id` bigint unsigned NOT NULL,\n  PRIMARY KEY (`permission_id`,`role_id`),\n  KEY `FK_role_has_permissions_roles` (`role_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('role_user')) {
                \DB::statement("CREATE TABLE `role_user` (\n  `user_id` int unsigned NOT NULL DEFAULT '0',\n  `role_id` bigint unsigned NOT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  KEY `role_id_fk_7953173` (`role_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('roles')) {
                \DB::statement("CREATE TABLE `roles` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `modulo_id` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `guard_name` (`guard_name`,`name`),\n  KEY `modulo_fk_2671095412367` (`modulo_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('sanctioning_ticket_articles')) {
                \DB::statement("CREATE TABLE `sanctioning_ticket_articles` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `sanctioning_ticket_id` bigint unsigned NOT NULL,\n  `nombre_articulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `monto` decimal(15,2) NOT NULL DEFAULT '0.00',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `sanctioning_ticket_articles_sanctioning_ticket_id_foreign` (`sanctioning_ticket_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('sanctioning_tickets')) {
                \DB::statement("CREATE TABLE `sanctioning_tickets` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `user_id` bigint unsigned NOT NULL,\n  `busine_id` int NOT NULL,\n  `guide_inspection_id` bigint unsigned NOT NULL,\n  `current_date` date DEFAULT NULL,\n  `ticket_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'tipo 1',\n  `description_approval` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `art_32` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `art_33` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `art_36` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `art_56` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'aplica cuando una entidad de trabajo no esta registrada',\n  `art_48` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `art_49` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `art_52` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `art_54` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `total_fine_amount` decimal(12,2) DEFAULT NULL,\n  `status` enum('pending','paid','annulled','cancel','approved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',\n  PRIMARY KEY (`id`),\n  KEY `sanctioning_tickets_user_id_foreign` (`user_id`),\n  KEY `sanctioning_tickets_busine_id_foreign` (`busine_id`),\n  KEY `sanctioning_tickets_guide_inspection_id_foreign` (`guide_inspection_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('settings')) {
                \DB::statement("CREATE TABLE `settings` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `setting_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `setting_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('single_registration')) {
                \DB::statement("CREATE TABLE `single_registration` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `busine_id` int NOT NULL,\n  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `rif` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `status` enum('paid','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',\n  `total_amount` decimal(12,2) NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `single_registration_busine_id_foreign` (`busine_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('students_with_disabilities')) {
                \DB::statement("CREATE TABLE `students_with_disabilities` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `school_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `estado_id` int NOT NULL,\n  `municipio_id` int NOT NULL,\n  `parroquia_id` int NOT NULL,\n  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `dea_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `linked` tinyint(1) NOT NULL DEFAULT '1',\n  `student_card_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `student_ci` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `tipo_discapacidad_general_id` bigint unsigned NOT NULL,\n  `academic_level` enum('inicial','primaria','secundaria','tsu','universitario','talleres','ince','arte_oficio') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `academic_sublevel` enum('pregrado','maestría','doctorado','post_grado') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `busine_id` int DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `students_with_disabilities_estado_id_foreign` (`estado_id`),\n  KEY `students_with_disabilities_municipio_id_foreign` (`municipio_id`),\n  KEY `students_with_disabilities_parroquia_id_foreign` (`parroquia_id`),\n  KEY `students_with_disabilities_tipo_discapacidad_general_id_foreign` (`tipo_discapacidad_general_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('supliers')) {
                \DB::statement("CREATE TABLE `supliers` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `type_rif` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `rif` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `social_networks` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `state_id` int DEFAULT NULL,\n  `municipality_id` int DEFAULT NULL,\n  `parishe_id` int DEFAULT NULL,\n  `tipo_discapacidad_general_id` bigint unsigned NOT NULL,\n  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `goods_supplier` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'es proveedor de bienes',\n  `goods_supplier_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `services_supplier` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'es proveedor de servicios',\n  `services_supplier_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `available_physical_space` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'tiene espacio fisico disponible',\n  `state_id_physical_space` int DEFAULT NULL,\n  `municipality_id_physical_space` int DEFAULT NULL,\n  `parishe_id_physical_space` int DEFAULT NULL,\n  `address_physical_space` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `type_disability_service` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `has_staff` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'tiene personal a su cargo',\n  `staff_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `has_equipment_multidisciplinary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'tiene equipo multidisciplinario',\n  `services_offer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'cuales servicios ofrece',\n  `requires_proof_registration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'requiere constancia de registro',\n  `payment_voucher` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'guardar vauvher de pago',\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `supliers_state_id_foreign` (`state_id`),\n  KEY `supliers_municipality_id_foreign` (`municipality_id`),\n  KEY `supliers_parishe_id_foreign` (`parishe_id`),\n  KEY `supliers_tipo_discapacidad_general_id_foreign` (`tipo_discapacidad_general_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('table_settings')) {
                \DB::statement("CREATE TABLE `table_settings` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `nombre_tabla` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `es_principal` tinyint(1) NOT NULL DEFAULT '0',\n  `descripcion` text COLLATE utf8mb4_unicode_ci,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=238 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('task_statuses')) {
                \DB::statement("CREATE TABLE `task_statuses` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('task_tags')) {
                \DB::statement("CREATE TABLE `task_tags` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `slug` enum('solicitud_inspeccion','actividad','agenda') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('task_task_tag')) {
                \DB::statement("CREATE TABLE `task_task_tag` (\n  `task_id` bigint unsigned NOT NULL,\n  `task_tag_id` bigint unsigned NOT NULL,\n  KEY `task_id_fk_8000988` (`task_id`),\n  KEY `task_tag_id_fk_8000988` (`task_tag_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('tasks')) {
                \DB::statement("CREATE TABLE `tasks` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,\n  `due_date` date DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  `status_id` bigint unsigned DEFAULT NULL,\n  `assigned_to_id` bigint unsigned DEFAULT NULL,\n  `created_by_id` bigint unsigned DEFAULT NULL,\n  `is_inspection` tinyint(1) NOT NULL DEFAULT '0',\n  `busine_id` bigint unsigned DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `status_fk_8000987` (`status_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('telescope_entries')) {
                \DB::statement("CREATE TABLE `telescope_entries` (\n  `sequence` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `batch_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `family_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `should_display_on_index` tinyint(1) NOT NULL DEFAULT '1',\n  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` datetime DEFAULT NULL,\n  PRIMARY KEY (`sequence`),\n  UNIQUE KEY `telescope_entries_uuid_unique` (`uuid`),\n  KEY `telescope_entries_batch_id_index` (`batch_id`),\n  KEY `telescope_entries_family_hash_index` (`family_hash`),\n  KEY `telescope_entries_created_at_index` (`created_at`),\n  KEY `telescope_entries_type_should_display_on_index_index` (`type`,`should_display_on_index`)\n) ENGINE=InnoDB AUTO_INCREMENT=173896 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('telescope_entries_tags')) {
                \DB::statement("CREATE TABLE `telescope_entries_tags` (\n  `entry_uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `tag` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  PRIMARY KEY (`entry_uuid`,`tag`),\n  KEY `telescope_entries_tags_tag_index` (`tag`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('telescope_monitoring')) {
                \DB::statement("CREATE TABLE `telescope_monitoring` (\n  `tag` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  PRIMARY KEY (`tag`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('temporary_closure_records')) {
                \DB::statement("CREATE TABLE `temporary_closure_records` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `busine_id` int NOT NULL,\n  `date` date NOT NULL,\n  `correlative` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `temporary_closure_records_busine_id_foreign` (`busine_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('tipo_deporte')) {
                \DB::statement("CREATE TABLE `tipo_deporte` (\n  `id` int NOT NULL AUTO_INCREMENT,\n  `nombre` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,\n  `created_by` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_by` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci");
            }
            
            if (!\Schema::hasTable('tipos_organizaciones_sociales')) {
                \DB::statement("CREATE TABLE `tipos_organizaciones_sociales` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('type_entes')) {
                \DB::statement("CREATE TABLE `type_entes` (\n  `id` int NOT NULL AUTO_INCREMENT,\n  `name` varchar(50) NOT NULL DEFAULT '',\n  `status` int NOT NULL,\n  `created_at` timestamp NOT NULL,\n  `updated_at` timestamp NOT NULL,\n  `deleted_at` timestamp NOT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci");
            }
            
            if (!\Schema::hasTable('type_interpretes')) {
                \DB::statement("CREATE TABLE `type_interpretes` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('unidad_registros')) {
                \DB::statement("CREATE TABLE `unidad_registros` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,\n  `estado_id` int NOT NULL,\n  `municipio_id` int NOT NULL,\n  `parroquia_id` int NOT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `unidad_registros_estado_id_foreign` (`estado_id`),\n  KEY `unidad_registros_municipio_id_foreign` (`municipio_id`),\n  KEY `unidad_registros_parroquia_id_foreign` (`parroquia_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('user_alerts')) {
                \DB::statement("CREATE TABLE `user_alerts` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `alert_text` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `alert_link` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('user_types')) {
                \DB::statement("CREATE TABLE `user_types` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('user_user_alert')) {
                \DB::statement("CREATE TABLE `user_user_alert` (\n  `user_alert_id` bigint unsigned NOT NULL,\n  `user_id` bigint unsigned NOT NULL,\n  `read` tinyint(1) NOT NULL DEFAULT '0',\n  KEY `user_alert_id_fk_8000971` (`user_alert_id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (!\Schema::hasTable('worshop_repair_technical_help')) {
                \DB::statement("CREATE TABLE `worshop_repair_technical_help` (\n  `id` bigint unsigned NOT NULL AUTO_INCREMENT,\n  `workshop_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `workshop_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,\n  `estado_id` int NOT NULL,\n  `municipio_id` int NOT NULL,\n  `parroquia_id` int NOT NULL,\n  `workshop_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,\n  `technical_device_id` int DEFAULT NULL,\n  `busine_id` bigint unsigned DEFAULT NULL,\n  `created_at` timestamp NULL DEFAULT NULL,\n  `updated_at` timestamp NULL DEFAULT NULL,\n  `deleted_at` timestamp NULL DEFAULT NULL,\n  PRIMARY KEY (`id`),\n  KEY `worshop_repair_technical_help_estado_id_foreign` (`estado_id`),\n  KEY `worshop_repair_technical_help_municipio_id_foreign` (`municipio_id`),\n  KEY `worshop_repair_technical_help_parroquia_id_foreign` (`parroquia_id`)\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            }
            
            if (\Schema::hasTable('actividades_economicas') && !\Schema::hasColumn('actividades_economicas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `actividades_economicas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('actividades_limitadas_discapacidades') && !\Schema::hasColumn('actividades_limitadas_discapacidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `actividades_limitadas_discapacidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('ad_modulos') && !\Schema::hasColumn('ad_modulos', 'created_At')) {
                \DB::statement("ALTER TABLE `ad_modulos` ADD COLUMN `created_At` timestamp NULL;");
            }
            
            if (\Schema::hasTable('ad_modulos') && !\Schema::hasColumn('ad_modulos', 'updated_at')) {
                \DB::statement("ALTER TABLE `ad_modulos` ADD COLUMN `updated_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('ad_modulos') && !\Schema::hasColumn('ad_modulos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `ad_modulos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('capacitaciones') && !\Schema::hasColumn('capacitaciones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `capacitaciones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('cargos') && !\Schema::hasColumn('cargos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `cargos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('causas_discapacidad') && !\Schema::hasColumn('causas_discapacidad', 'deleted_at')) {
                \DB::statement("ALTER TABLE `causas_discapacidad` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('causas_discapacidad_especifica') && !\Schema::hasColumn('causas_discapacidad_especifica', 'deleted_at')) {
                \DB::statement("ALTER TABLE `causas_discapacidad_especifica` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('causas_migraciones') && !\Schema::hasColumn('causas_migraciones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `causas_migraciones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('citas') && !\Schema::hasColumn('citas', 'ofert_id')) {
                \DB::statement("ALTER TABLE `citas` ADD COLUMN `ofert_id` bigint unsigned NULL;");
            }
            
            if (\Schema::hasTable('citas') && !\Schema::hasColumn('citas', 'busine_id')) {
                \DB::statement("ALTER TABLE `citas` ADD COLUMN `busine_id` int NOT NULL;");
            }
            
            if (\Schema::hasTable('citas') && !\Schema::hasColumn('citas', 'contacto')) {
                \DB::statement("ALTER TABLE `citas` ADD COLUMN `contacto` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL;");
            }
            
            if (\Schema::hasTable('citas') && !\Schema::hasColumn('citas', 'hora')) {
                \DB::statement("ALTER TABLE `citas` ADD COLUMN `hora` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('citas') && !\Schema::hasColumn('citas', 'modalidad')) {
                \DB::statement("ALTER TABLE `citas` ADD COLUMN `modalidad` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('citas') && !\Schema::hasColumn('citas', 'telefono')) {
                \DB::statement("ALTER TABLE `citas` ADD COLUMN `telefono` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('citas') && !\Schema::hasColumn('citas', 'citado')) {
                \DB::statement("ALTER TABLE `citas` ADD COLUMN `citado` int NULL DEFAULT 0;");
            }
            
            if (\Schema::hasTable('citas') && !\Schema::hasColumn('citas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `citas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('clasificaciones_discapacidades') && !\Schema::hasColumn('clasificaciones_discapacidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `clasificaciones_discapacidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('comites') && !\Schema::hasColumn('comites', 'deleted_at')) {
                \DB::statement("ALTER TABLE `comites` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('comites_comunitarios') && !\Schema::hasColumn('comites_comunitarios', 'deleted_at')) {
                \DB::statement("ALTER TABLE `comites_comunitarios` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('comunas') && !\Schema::hasColumn('comunas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `comunas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('condiciones_discapacidades') && !\Schema::hasColumn('condiciones_discapacidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `condiciones_discapacidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('configuraciones') && !\Schema::hasColumn('configuraciones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `configuraciones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('consejos_comunales') && !\Schema::hasColumn('consejos_comunales', 'deleted_at')) {
                \DB::statement("ALTER TABLE `consejos_comunales` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('datos_empresa') && !\Schema::hasColumn('datos_empresa', 'created_at')) {
                \DB::statement("ALTER TABLE `datos_empresa` ADD COLUMN `created_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('datos_empresa') && !\Schema::hasColumn('datos_empresa', 'updated_at')) {
                \DB::statement("ALTER TABLE `datos_empresa` ADD COLUMN `updated_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('datos_empresa') && !\Schema::hasColumn('datos_empresa', 'deleted_at')) {
                \DB::statement("ALTER TABLE `datos_empresa` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('datos_laborales') && !\Schema::hasColumn('datos_laborales', 'created_at')) {
                \DB::statement("ALTER TABLE `datos_laborales` ADD COLUMN `created_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('datos_laborales') && !\Schema::hasColumn('datos_laborales', 'updated_at')) {
                \DB::statement("ALTER TABLE `datos_laborales` ADD COLUMN `updated_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('datos_laborales') && !\Schema::hasColumn('datos_laborales', 'deleted_at')) {
                \DB::statement("ALTER TABLE `datos_laborales` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('dd') && !\Schema::hasColumn('dd', 'created_at')) {
                \DB::statement("ALTER TABLE `dd` ADD COLUMN `created_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('dd') && !\Schema::hasColumn('dd', 'uodated_at')) {
                \DB::statement("ALTER TABLE `dd` ADD COLUMN `uodated_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('dd') && !\Schema::hasColumn('dd', 'deleted_at')) {
                \DB::statement("ALTER TABLE `dd` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('declaraciones') && !\Schema::hasColumn('declaraciones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `declaraciones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('declaraciones_antiguas') && !\Schema::hasColumn('declaraciones_antiguas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `declaraciones_antiguas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('declaraciones_denuncias') && !\Schema::hasColumn('declaraciones_denuncias', 'deleted_at')) {
                \DB::statement("ALTER TABLE `declaraciones_denuncias` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('declaraciones_detalles') && !\Schema::hasColumn('declaraciones_detalles', 'deleted_at')) {
                \DB::statement("ALTER TABLE `declaraciones_detalles` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('discapacidades') && !\Schema::hasColumn('discapacidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `discapacidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('discapacidades_empleos') && !\Schema::hasColumn('discapacidades_empleos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `discapacidades_empleos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('empleos') && !\Schema::hasColumn('empleos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `empleos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'expedient_id')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `expedient_id` int NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'cesante')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `cesante` varchar(2) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT 'NO';");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'hospital_center')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `hospital_center` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'human_help')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `human_help` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'maintenance_and_repair')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `maintenance_and_repair` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'ortesis_protesis')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `ortesis_protesis` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'ortesis_laboratories')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `ortesis_laboratories` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'has_workers_interpretes')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `has_workers_interpretes` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'have_certificate')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `have_certificate` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'is_educational_center')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `is_educational_center` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'has_delivered_homes')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `has_delivered_homes` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'is_notify')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `is_notify` tinyint NOT NULL DEFAULT 2;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'is_temporal_closure')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `is_temporal_closure` tinyint(1) NULL DEFAULT 0;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'fecha_activacion')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `fecha_activacion` timestamp NULL;");
            }
            
            if (\Schema::hasTable('empresas') && !\Schema::hasColumn('empresas', 'fecha_cese')) {
                \DB::statement("ALTER TABLE `empresas` ADD COLUMN `fecha_cese` timestamp NULL;");
            }
            
            if (\Schema::hasTable('especialidades') && !\Schema::hasColumn('especialidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `especialidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('especialidades_medicas') && !\Schema::hasColumn('especialidades_medicas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `especialidades_medicas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('estados') && !\Schema::hasColumn('estados', 'deleted_at')) {
                \DB::statement("ALTER TABLE `estados` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('estados_civiles') && !\Schema::hasColumn('estados_civiles', 'deleted_at')) {
                \DB::statement("ALTER TABLE `estados_civiles` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('etnia') && !\Schema::hasColumn('etnia', 'deleted_at')) {
                \DB::statement("ALTER TABLE `etnia` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('experiencia_laboral') && !\Schema::hasColumn('experiencia_laboral', 'deleted_at')) {
                \DB::statement("ALTER TABLE `experiencia_laboral` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('experiencias_laborales') && !\Schema::hasColumn('experiencias_laborales', 'deleted_at')) {
                \DB::statement("ALTER TABLE `experiencias_laborales` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('extravios') && !\Schema::hasColumn('extravios', 'deleted_at')) {
                \DB::statement("ALTER TABLE `extravios` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('fenotipo') && !\Schema::hasColumn('fenotipo', 'deleted_at')) {
                \DB::statement("ALTER TABLE `fenotipo` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('fiscales') && !\Schema::hasColumn('fiscales', 'deleted_at')) {
                \DB::statement("ALTER TABLE `fiscales` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('fiscalizaciones') && !\Schema::hasColumn('fiscalizaciones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `fiscalizaciones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'telefono')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `telefono` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'email_verified_at')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `email_verified_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'initials')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `initials` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'role_id')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `role_id` int NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'country_id')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `country_id` int NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'municipality_id')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `municipality_id` int NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'parishe_id')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `parishe_id` int NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'unidad_registro_id')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `unidad_registro_id` bigint unsigned NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'position_id')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `position_id` int NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'providence_administrative')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `providence_administrative` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'providence_date')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `providence_date` date NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'inspection_unit_id')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `inspection_unit_id` int NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'colour')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `colour` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'birthdate')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `birthdate` date NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'remember_token')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `remember_token` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'created_at')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `created_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'google2fa_secret')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `google2fa_secret` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'google2fa_enabled')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `google2fa_enabled` tinyint(1) NOT NULL DEFAULT 0;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'updated_at')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `updated_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'deleted_at')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'signature_path')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `signature_path` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'modulo_id')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `modulo_id` bigint unsigned NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'ong_id')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `ong_id` bigint unsigned NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'persona_discapacidad_id')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `persona_discapacidad_id` int NULL;");
            }
            
            if (\Schema::hasTable('fos_user') && !\Schema::hasColumn('fos_user', 'type_document')) {
                \DB::statement("ALTER TABLE `fos_user` ADD COLUMN `type_document` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NULL;");
            }
            
            if (\Schema::hasTable('fundaciones') && !\Schema::hasColumn('fundaciones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `fundaciones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('grados_discapacidades') && !\Schema::hasColumn('grados_discapacidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `grados_discapacidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('grados_instrucciones') && !\Schema::hasColumn('grados_instrucciones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `grados_instrucciones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('habilidades_y_destrezas') && !\Schema::hasColumn('habilidades_y_destrezas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `habilidades_y_destrezas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('hospitales') && !\Schema::hasColumn('hospitales', 'deleted_at')) {
                \DB::statement("ALTER TABLE `hospitales` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('instituciones_ayudas_tecnicas') && !\Schema::hasColumn('instituciones_ayudas_tecnicas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `instituciones_ayudas_tecnicas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('jgh') && !\Schema::hasColumn('jgh', 'created_at')) {
                \DB::statement("ALTER TABLE `jgh` ADD COLUMN `created_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('jgh') && !\Schema::hasColumn('jgh', 'updated_at')) {
                \DB::statement("ALTER TABLE `jgh` ADD COLUMN `updated_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('jgh') && !\Schema::hasColumn('jgh', 'deleted_at')) {
                \DB::statement("ALTER TABLE `jgh` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('jornadas') && !\Schema::hasColumn('jornadas', 'status')) {
                \DB::statement("ALTER TABLE `jornadas` ADD COLUMN `status` int NOT NULL DEFAULT 1;");
            }
            
            if (\Schema::hasTable('jornadas') && !\Schema::hasColumn('jornadas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `jornadas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('laborales_inactivos') && !\Schema::hasColumn('laborales_inactivos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `laborales_inactivos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('localizacion') && !\Schema::hasColumn('localizacion', 'deleted_at')) {
                \DB::statement("ALTER TABLE `localizacion` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('medicos') && !\Schema::hasColumn('medicos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `medicos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('motivo_retiro') && !\Schema::hasColumn('motivo_retiro', 'deleted_at')) {
                \DB::statement("ALTER TABLE `motivo_retiro` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('motivoreimpresion') && !\Schema::hasColumn('motivoreimpresion', 'deleted_at')) {
                \DB::statement("ALTER TABLE `motivoreimpresion` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('motivos_inspecciones') && !\Schema::hasColumn('motivos_inspecciones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `motivos_inspecciones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('municipios') && !\Schema::hasColumn('municipios', 'deleted_at')) {
                \DB::statement("ALTER TABLE `municipios` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('nacionalidades') && !\Schema::hasColumn('nacionalidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `nacionalidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('niveles_dependencia_discapacidades') && !\Schema::hasColumn('niveles_dependencia_discapacidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `niveles_dependencia_discapacidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('noticias') && !\Schema::hasColumn('noticias', 'deleted_at')) {
                \DB::statement("ALTER TABLE `noticias` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('ocupaciones') && !\Schema::hasColumn('ocupaciones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `ocupaciones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('origenes_discapacidades') && !\Schema::hasColumn('origenes_discapacidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `origenes_discapacidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('pais') && !\Schema::hasColumn('pais', 'deleted_at')) {
                \DB::statement("ALTER TABLE `pais` ADD COLUMN `deleted_at` datetime NULL;");
            }
            
            if (\Schema::hasTable('parentezcos') && !\Schema::hasColumn('parentezcos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `parentezcos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('parroquias') && !\Schema::hasColumn('parroquias', 'deleted_at')) {
                \DB::statement("ALTER TABLE `parroquias` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('perfiles') && !\Schema::hasColumn('perfiles', 'deleted_at')) {
                \DB::statement("ALTER TABLE `perfiles` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('periodos') && !\Schema::hasColumn('periodos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `periodos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('periodos') && !\Schema::hasColumn('periodos', 'status')) {
                \DB::statement("ALTER TABLE `periodos` ADD COLUMN `status` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL;");
            }
            
            if (\Schema::hasTable('periodos') && !\Schema::hasColumn('periodos', 'fecha_inicio')) {
                \DB::statement("ALTER TABLE `periodos` ADD COLUMN `fecha_inicio` date NULL;");
            }
            
            if (\Schema::hasTable('periodos') && !\Schema::hasColumn('periodos', 'fecha_fin')) {
                \DB::statement("ALTER TABLE `periodos` ADD COLUMN `fecha_fin` date NULL;");
            }
            
            if (\Schema::hasTable('permisos') && !\Schema::hasColumn('permisos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `permisos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('personas_actividad_limitadas') && !\Schema::hasColumn('personas_actividad_limitadas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `personas_actividad_limitadas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('personas_certificadas') && !\Schema::hasColumn('personas_certificadas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `personas_certificadas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('personas_discapacidades') && !\Schema::hasColumn('personas_discapacidades', 'genero_id')) {
                \DB::statement("ALTER TABLE `personas_discapacidades` ADD COLUMN `genero_id` int NULL;");
            }
            
            if (\Schema::hasTable('personas_discapacidades') && !\Schema::hasColumn('personas_discapacidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `personas_discapacidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('personas_discapacidades') && !\Schema::hasColumn('personas_discapacidades', 'albergues')) {
                \DB::statement("ALTER TABLE `personas_discapacidades` ADD COLUMN `albergues` varchar(2) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('personas_discapacidades') && !\Schema::hasColumn('personas_discapacidades', 'crp')) {
                \DB::statement("ALTER TABLE `personas_discapacidades` ADD COLUMN `crp` varchar(2) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('personas_discapacidades') && !\Schema::hasColumn('personas_discapacidades', 'adulto_mayor')) {
                \DB::statement("ALTER TABLE `personas_discapacidades` ADD COLUMN `adulto_mayor` varchar(2) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('personas_discapacidades') && !\Schema::hasColumn('personas_discapacidades', 'viveen')) {
                \DB::statement("ALTER TABLE `personas_discapacidades` ADD COLUMN `viveen` varchar(2) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL;");
            }
            
            if (\Schema::hasTable('personas_discapacidades_empresas') && !\Schema::hasColumn('personas_discapacidades_empresas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `personas_discapacidades_empresas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('personas_discapacidades_tipos_discapacidades') && !\Schema::hasColumn('personas_discapacidades_tipos_discapacidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `personas_discapacidades_tipos_discapacidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('personas_misiones') && !\Schema::hasColumn('personas_misiones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `personas_misiones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('planilla_oacs') && !\Schema::hasColumn('planilla_oacs', 'deleted_at')) {
                \DB::statement("ALTER TABLE `planilla_oacs` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('preguntas_simples') && !\Schema::hasColumn('preguntas_simples', 'deleted_at')) {
                \DB::statement("ALTER TABLE `preguntas_simples` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('presidente') && !\Schema::hasColumn('presidente', 'deleted_at')) {
                \DB::statement("ALTER TABLE `presidente` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('queryfinalreporte') && !\Schema::hasColumn('queryfinalreporte', 'created_at')) {
                \DB::statement("ALTER TABLE `queryfinalreporte` ADD COLUMN `created_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('queryfinalreporte') && !\Schema::hasColumn('queryfinalreporte', 'updated_at')) {
                \DB::statement("ALTER TABLE `queryfinalreporte` ADD COLUMN `updated_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('queryfinalreporte') && !\Schema::hasColumn('queryfinalreporte', 'deleted_at')) {
                \DB::statement("ALTER TABLE `queryfinalreporte` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('rangos_dominios') && !\Schema::hasColumn('rangos_dominios', 'deleted_at')) {
                \DB::statement("ALTER TABLE `rangos_dominios` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('regimenes_estudios') && !\Schema::hasColumn('regimenes_estudios', 'deleted_at')) {
                \DB::statement("ALTER TABLE `regimenes_estudios` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('renovacion_certificados') && !\Schema::hasColumn('renovacion_certificados', 'deleted_at')) {
                \DB::statement("ALTER TABLE `renovacion_certificados` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('sectores_empresas') && !\Schema::hasColumn('sectores_empresas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `sectores_empresas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('sexos') && !\Schema::hasColumn('sexos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `sexos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('solicitantes_ayudas_tecnicas') && !\Schema::hasColumn('solicitantes_ayudas_tecnicas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `solicitantes_ayudas_tecnicas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('solicitudes_ayudas_tecnicas') && !\Schema::hasColumn('solicitudes_ayudas_tecnicas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `solicitudes_ayudas_tecnicas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('status') && !\Schema::hasColumn('status', 'deleted_at')) {
                \DB::statement("ALTER TABLE `status` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('status_ayuda_tecnicas') && !\Schema::hasColumn('status_ayuda_tecnicas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `status_ayuda_tecnicas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('talleres') && !\Schema::hasColumn('talleres', 'deleted_at')) {
                \DB::statement("ALTER TABLE `talleres` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('temporal_jgh') && !\Schema::hasColumn('temporal_jgh', 'created_at')) {
                \DB::statement("ALTER TABLE `temporal_jgh` ADD COLUMN `created_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('temporal_jgh') && !\Schema::hasColumn('temporal_jgh', 'updated_at')) {
                \DB::statement("ALTER TABLE `temporal_jgh` ADD COLUMN `updated_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('temporal_jgh') && !\Schema::hasColumn('temporal_jgh', 'deleted_at')) {
                \DB::statement("ALTER TABLE `temporal_jgh` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipo_actividadcultural') && !\Schema::hasColumn('tipo_actividadcultural', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipo_actividadcultural` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipo_alergia') && !\Schema::hasColumn('tipo_alergia', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipo_alergia` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipo_carreras') && !\Schema::hasColumn('tipo_carreras', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipo_carreras` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipo_enfermedades') && !\Schema::hasColumn('tipo_enfermedades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipo_enfermedades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipo_medicamentos') && !\Schema::hasColumn('tipo_medicamentos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipo_medicamentos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipo_misiones') && !\Schema::hasColumn('tipo_misiones', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipo_misiones` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipo_solicitud_ayuda_tecnicas') && !\Schema::hasColumn('tipo_solicitud_ayuda_tecnicas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipo_solicitud_ayuda_tecnicas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipo_terapias') && !\Schema::hasColumn('tipo_terapias', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipo_terapias` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipocentrosalud') && !\Schema::hasColumn('tipocentrosalud', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipocentrosalud` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipoprocedenciaagua') && !\Schema::hasColumn('tipoprocedenciaagua', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipoprocedenciaagua` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipoprocedenciaelectricidad') && !\Schema::hasColumn('tipoprocedenciaelectricidad', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipoprocedenciaelectricidad` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tiporesiduos') && !\Schema::hasColumn('tiporesiduos', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tiporesiduos` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_afectacion') && !\Schema::hasColumn('tipos_afectacion', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_afectacion` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_ayuda_tecnicas') && !\Schema::hasColumn('tipos_ayuda_tecnicas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_ayuda_tecnicas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_beneficio') && !\Schema::hasColumn('tipos_beneficio', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_beneficio` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_cedulas') && !\Schema::hasColumn('tipos_cedulas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_cedulas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_competencias') && !\Schema::hasColumn('tipos_competencias', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_competencias` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_condicion') && !\Schema::hasColumn('tipos_condicion', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_condicion` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_discapacidad_especifica') && !\Schema::hasColumn('tipos_discapacidad_especifica', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_discapacidad_especifica` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_discapacidad_general') && !\Schema::hasColumn('tipos_discapacidad_general', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_discapacidad_general` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_discapacidades') && !\Schema::hasColumn('tipos_discapacidades', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_discapacidades` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_empresas') && !\Schema::hasColumn('tipos_empresas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_empresas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_intervencion') && !\Schema::hasColumn('tipos_intervencion', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_intervencion` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_jornadas') && !\Schema::hasColumn('tipos_jornadas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_jornadas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_registro_ayuda_tecnicas') && !\Schema::hasColumn('tipos_registro_ayuda_tecnicas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_registro_ayuda_tecnicas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_rif') && !\Schema::hasColumn('tipos_rif', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_rif` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_sector_empresa') && !\Schema::hasColumn('tipos_sector_empresa', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_sector_empresa` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_solicitud_ayuda_tecnicas') && !\Schema::hasColumn('tipos_solicitud_ayuda_tecnicas', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_solicitud_ayuda_tecnicas` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_supervicion') && !\Schema::hasColumn('tipos_supervicion', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_supervicion` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_terapias') && !\Schema::hasColumn('tipos_terapias', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_terapias` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_usuarios') && !\Schema::hasColumn('tipos_usuarios', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_usuarios` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipos_voceros') && !\Schema::hasColumn('tipos_voceros', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipos_voceros` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tiposervicio') && !\Schema::hasColumn('tiposervicio', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tiposervicio` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipotenencia') && !\Schema::hasColumn('tipotenencia', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipotenencia` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipovia') && !\Schema::hasColumn('tipovia', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipovia` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipovivienda') && !\Schema::hasColumn('tipovivienda', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipovivienda` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('tipozona') && !\Schema::hasColumn('tipozona', 'deleted_at')) {
                \DB::statement("ALTER TABLE `tipozona` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('total_trabajadores_por_semestre') && !\Schema::hasColumn('total_trabajadores_por_semestre', 'created_at')) {
                \DB::statement("ALTER TABLE `total_trabajadores_por_semestre` ADD COLUMN `created_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('total_trabajadores_por_semestre') && !\Schema::hasColumn('total_trabajadores_por_semestre', 'updated_at')) {
                \DB::statement("ALTER TABLE `total_trabajadores_por_semestre` ADD COLUMN `updated_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('total_trabajadores_por_semestre') && !\Schema::hasColumn('total_trabajadores_por_semestre', 'deleted_at')) {
                \DB::statement("ALTER TABLE `total_trabajadores_por_semestre` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('trabajadores') && !\Schema::hasColumn('trabajadores', 'created_at')) {
                \DB::statement("ALTER TABLE `trabajadores` ADD COLUMN `created_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('trabajadores') && !\Schema::hasColumn('trabajadores', 'updated_at')) {
                \DB::statement("ALTER TABLE `trabajadores` ADD COLUMN `updated_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('trabajadores') && !\Schema::hasColumn('trabajadores', 'deleted_at')) {
                \DB::statement("ALTER TABLE `trabajadores` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('url_declaraciones_denuncias') && !\Schema::hasColumn('url_declaraciones_denuncias', 'deleted_at')) {
                \DB::statement("ALTER TABLE `url_declaraciones_denuncias` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('voceros') && !\Schema::hasColumn('voceros', 'deleted_at')) {
                \DB::statement("ALTER TABLE `voceros` ADD COLUMN `deleted_at` timestamp NULL;");
            }
            
            if (\Schema::hasTable('actividades_economicas') && \Schema::hasColumn('actividades_economicas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'actividades_economicas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `actividades_economicas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('actividades_economicas') && \Schema::hasColumn('actividades_economicas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'actividades_economicas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `actividades_economicas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('actividades_limitadas_discapacidades') && \Schema::hasColumn('actividades_limitadas_discapacidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'actividades_limitadas_discapacidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `actividades_limitadas_discapacidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('actividades_limitadas_discapacidades') && \Schema::hasColumn('actividades_limitadas_discapacidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'actividades_limitadas_discapacidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `actividades_limitadas_discapacidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('capacitaciones') && \Schema::hasColumn('capacitaciones', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'capacitaciones', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `capacitaciones` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('capacitaciones') && \Schema::hasColumn('capacitaciones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'capacitaciones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `capacitaciones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('cargos') && \Schema::hasColumn('cargos', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'cargos', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `cargos` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('cargos') && \Schema::hasColumn('cargos', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'cargos', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `cargos` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('causas_discapacidad') && \Schema::hasColumn('causas_discapacidad', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'causas_discapacidad', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `causas_discapacidad` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('causas_discapacidad') && \Schema::hasColumn('causas_discapacidad', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'causas_discapacidad', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `causas_discapacidad` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('causas_discapacidad_especifica') && \Schema::hasColumn('causas_discapacidad_especifica', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'causas_discapacidad_especifica', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `causas_discapacidad_especifica` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('causas_discapacidad_especifica') && \Schema::hasColumn('causas_discapacidad_especifica', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'causas_discapacidad_especifica', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `causas_discapacidad_especifica` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('causas_migraciones') && \Schema::hasColumn('causas_migraciones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'causas_migraciones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `causas_migraciones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('citas') && \Schema::hasColumn('citas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'citas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `citas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('citas') && \Schema::hasColumn('citas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'citas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `citas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('clasificaciones_discapacidades') && \Schema::hasColumn('clasificaciones_discapacidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'clasificaciones_discapacidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `clasificaciones_discapacidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('clasificaciones_discapacidades') && \Schema::hasColumn('clasificaciones_discapacidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'clasificaciones_discapacidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `clasificaciones_discapacidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('comites') && \Schema::hasColumn('comites', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'comites', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `comites` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('comites') && \Schema::hasColumn('comites', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'comites', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `comites` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('comites_comunitarios') && \Schema::hasColumn('comites_comunitarios', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'comites_comunitarios', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `comites_comunitarios` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('comites_comunitarios') && \Schema::hasColumn('comites_comunitarios', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'comites_comunitarios', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `comites_comunitarios` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('comunas') && \Schema::hasColumn('comunas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'comunas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `comunas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('comunas') && \Schema::hasColumn('comunas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'comunas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `comunas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('condiciones_discapacidades') && \Schema::hasColumn('condiciones_discapacidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'condiciones_discapacidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `condiciones_discapacidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('condiciones_discapacidades') && \Schema::hasColumn('condiciones_discapacidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'condiciones_discapacidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `condiciones_discapacidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('configuraciones') && \Schema::hasColumn('configuraciones', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'configuraciones', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `configuraciones` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('configuraciones') && \Schema::hasColumn('configuraciones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'configuraciones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `configuraciones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('consejos_comunales') && \Schema::hasColumn('consejos_comunales', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'consejos_comunales', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `consejos_comunales` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('consejos_comunales') && \Schema::hasColumn('consejos_comunales', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'consejos_comunales', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `consejos_comunales` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('declaraciones') && \Schema::hasColumn('declaraciones', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'declaraciones', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `declaraciones` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('declaraciones') && \Schema::hasColumn('declaraciones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'declaraciones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `declaraciones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('declaraciones_antiguas') && \Schema::hasColumn('declaraciones_antiguas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'declaraciones_antiguas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `declaraciones_antiguas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('declaraciones_antiguas') && \Schema::hasColumn('declaraciones_antiguas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'declaraciones_antiguas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `declaraciones_antiguas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('declaraciones_denuncias') && \Schema::hasColumn('declaraciones_denuncias', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'declaraciones_denuncias', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `declaraciones_denuncias` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('declaraciones_denuncias') && \Schema::hasColumn('declaraciones_denuncias', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'declaraciones_denuncias', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `declaraciones_denuncias` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('declaraciones_detalles') && \Schema::hasColumn('declaraciones_detalles', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'declaraciones_detalles', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `declaraciones_detalles` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('declaraciones_detalles') && \Schema::hasColumn('declaraciones_detalles', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'declaraciones_detalles', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `declaraciones_detalles` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('discapacidades') && \Schema::hasColumn('discapacidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'discapacidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `discapacidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('discapacidades') && \Schema::hasColumn('discapacidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'discapacidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `discapacidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('discapacidades_empleos') && \Schema::hasColumn('discapacidades_empleos', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'discapacidades_empleos', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `discapacidades_empleos` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('discapacidades_empleos') && \Schema::hasColumn('discapacidades_empleos', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'discapacidades_empleos', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `discapacidades_empleos` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('empleos') && \Schema::hasColumn('empleos', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'empleos', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `empleos` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('empleos') && \Schema::hasColumn('empleos', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'empleos', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `empleos` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('empresas') && \Schema::hasColumn('empresas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'empresas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `empresas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('empresas') && \Schema::hasColumn('empresas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'empresas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `empresas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('especialidades') && \Schema::hasColumn('especialidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'especialidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `especialidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('especialidades') && \Schema::hasColumn('especialidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'especialidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `especialidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('especialidades_medicas') && \Schema::hasColumn('especialidades_medicas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'especialidades_medicas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `especialidades_medicas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('especialidades_medicas') && \Schema::hasColumn('especialidades_medicas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'especialidades_medicas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `especialidades_medicas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('estados') && \Schema::hasColumn('estados', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'estados', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `estados` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('estados') && \Schema::hasColumn('estados', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'estados', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `estados` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('estados_civiles') && \Schema::hasColumn('estados_civiles', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'estados_civiles', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `estados_civiles` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('estados_civiles') && \Schema::hasColumn('estados_civiles', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'estados_civiles', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `estados_civiles` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('etnia') && \Schema::hasColumn('etnia', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'etnia', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `etnia` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('etnia') && \Schema::hasColumn('etnia', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'etnia', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `etnia` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('experiencia_laboral') && \Schema::hasColumn('experiencia_laboral', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'experiencia_laboral', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `experiencia_laboral` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('experiencia_laboral') && \Schema::hasColumn('experiencia_laboral', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'experiencia_laboral', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `experiencia_laboral` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('experiencias_laborales') && \Schema::hasColumn('experiencias_laborales', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'experiencias_laborales', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `experiencias_laborales` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('experiencias_laborales') && \Schema::hasColumn('experiencias_laborales', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'experiencias_laborales', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `experiencias_laborales` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('extravios') && \Schema::hasColumn('extravios', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'extravios', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `extravios` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('extravios') && \Schema::hasColumn('extravios', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'extravios', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `extravios` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('fenotipo') && \Schema::hasColumn('fenotipo', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'fenotipo', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `fenotipo` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('fenotipo') && \Schema::hasColumn('fenotipo', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'fenotipo', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `fenotipo` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('fiscales') && \Schema::hasColumn('fiscales', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'fiscales', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `fiscales` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('fiscales') && \Schema::hasColumn('fiscales', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'fiscales', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `fiscales` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('fiscalizaciones') && \Schema::hasColumn('fiscalizaciones', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'fiscalizaciones', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `fiscalizaciones` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('fiscalizaciones') && \Schema::hasColumn('fiscalizaciones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'fiscalizaciones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `fiscalizaciones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('fos_user') && \Schema::hasColumn('fos_user', 'id')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'fos_user', 'id']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'bigint unsigned'
                        || $__curNullable !== 'no'
                        || $__curExtra !== 'auto_increment'
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `fos_user` MODIFY COLUMN `id` bigint unsigned NOT NULL auto_increment;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('fundaciones') && \Schema::hasColumn('fundaciones', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'fundaciones', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `fundaciones` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('fundaciones') && \Schema::hasColumn('fundaciones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'fundaciones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `fundaciones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('grados_discapacidades') && \Schema::hasColumn('grados_discapacidades', 'id')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'grados_discapacidades', 'id']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'bigint unsigned'
                        || $__curNullable !== 'no'
                        || $__curExtra !== 'auto_increment'
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `grados_discapacidades` MODIFY COLUMN `id` bigint unsigned NOT NULL auto_increment;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('grados_discapacidades') && \Schema::hasColumn('grados_discapacidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'grados_discapacidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `grados_discapacidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('grados_discapacidades') && \Schema::hasColumn('grados_discapacidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'grados_discapacidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `grados_discapacidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('grados_instrucciones') && \Schema::hasColumn('grados_instrucciones', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'grados_instrucciones', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `grados_instrucciones` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('grados_instrucciones') && \Schema::hasColumn('grados_instrucciones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'grados_instrucciones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `grados_instrucciones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('habilidades_y_destrezas') && \Schema::hasColumn('habilidades_y_destrezas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'habilidades_y_destrezas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `habilidades_y_destrezas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('habilidades_y_destrezas') && \Schema::hasColumn('habilidades_y_destrezas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'habilidades_y_destrezas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `habilidades_y_destrezas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('hospitales') && \Schema::hasColumn('hospitales', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'hospitales', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `hospitales` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('hospitales') && \Schema::hasColumn('hospitales', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'hospitales', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `hospitales` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('instituciones_ayudas_tecnicas') && \Schema::hasColumn('instituciones_ayudas_tecnicas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'instituciones_ayudas_tecnicas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `instituciones_ayudas_tecnicas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('instituciones_ayudas_tecnicas') && \Schema::hasColumn('instituciones_ayudas_tecnicas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'instituciones_ayudas_tecnicas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `instituciones_ayudas_tecnicas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('jornadas') && \Schema::hasColumn('jornadas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'jornadas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `jornadas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('jornadas') && \Schema::hasColumn('jornadas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'jornadas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `jornadas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('laborales_inactivos') && \Schema::hasColumn('laborales_inactivos', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'laborales_inactivos', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `laborales_inactivos` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('laborales_inactivos') && \Schema::hasColumn('laborales_inactivos', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'laborales_inactivos', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `laborales_inactivos` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('localizacion') && \Schema::hasColumn('localizacion', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'localizacion', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `localizacion` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('localizacion') && \Schema::hasColumn('localizacion', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'localizacion', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `localizacion` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('medicos') && \Schema::hasColumn('medicos', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'medicos', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `medicos` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('medicos') && \Schema::hasColumn('medicos', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'medicos', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `medicos` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('motivo_retiro') && \Schema::hasColumn('motivo_retiro', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'motivo_retiro', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `motivo_retiro` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('motivo_retiro') && \Schema::hasColumn('motivo_retiro', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'motivo_retiro', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `motivo_retiro` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('motivoreimpresion') && \Schema::hasColumn('motivoreimpresion', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'motivoreimpresion', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `motivoreimpresion` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('motivoreimpresion') && \Schema::hasColumn('motivoreimpresion', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'motivoreimpresion', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `motivoreimpresion` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('motivos_inspecciones') && \Schema::hasColumn('motivos_inspecciones', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'motivos_inspecciones', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `motivos_inspecciones` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('motivos_inspecciones') && \Schema::hasColumn('motivos_inspecciones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'motivos_inspecciones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `motivos_inspecciones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('nacionalidades') && \Schema::hasColumn('nacionalidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'nacionalidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `nacionalidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('nacionalidades') && \Schema::hasColumn('nacionalidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'nacionalidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `nacionalidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('niveles_dependencia_discapacidades') && \Schema::hasColumn('niveles_dependencia_discapacidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'niveles_dependencia_discapacidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `niveles_dependencia_discapacidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('niveles_dependencia_discapacidades') && \Schema::hasColumn('niveles_dependencia_discapacidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'niveles_dependencia_discapacidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `niveles_dependencia_discapacidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('noticias') && \Schema::hasColumn('noticias', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'noticias', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `noticias` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('noticias') && \Schema::hasColumn('noticias', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'noticias', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `noticias` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('ocupaciones') && \Schema::hasColumn('ocupaciones', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'ocupaciones', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `ocupaciones` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('ocupaciones') && \Schema::hasColumn('ocupaciones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'ocupaciones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `ocupaciones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('origenes_discapacidades') && \Schema::hasColumn('origenes_discapacidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'origenes_discapacidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `origenes_discapacidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('origenes_discapacidades') && \Schema::hasColumn('origenes_discapacidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'origenes_discapacidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `origenes_discapacidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('parentezcos') && \Schema::hasColumn('parentezcos', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'parentezcos', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `parentezcos` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('parentezcos') && \Schema::hasColumn('parentezcos', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'parentezcos', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `parentezcos` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('perfiles') && \Schema::hasColumn('perfiles', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'perfiles', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `perfiles` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('perfiles') && \Schema::hasColumn('perfiles', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'perfiles', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `perfiles` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('permisos') && \Schema::hasColumn('permisos', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'permisos', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `permisos` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('permisos') && \Schema::hasColumn('permisos', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'permisos', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `permisos` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_actividad_limitadas') && \Schema::hasColumn('personas_actividad_limitadas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_actividad_limitadas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_actividad_limitadas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_actividad_limitadas') && \Schema::hasColumn('personas_actividad_limitadas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_actividad_limitadas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_actividad_limitadas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_certificadas') && \Schema::hasColumn('personas_certificadas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_certificadas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_certificadas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_certificadas') && \Schema::hasColumn('personas_certificadas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_certificadas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_certificadas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_discapacidades') && \Schema::hasColumn('personas_discapacidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_discapacidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_discapacidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_discapacidades') && \Schema::hasColumn('personas_discapacidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_discapacidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_discapacidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_discapacidades_empresas') && \Schema::hasColumn('personas_discapacidades_empresas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_discapacidades_empresas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_discapacidades_empresas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_discapacidades_empresas') && \Schema::hasColumn('personas_discapacidades_empresas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_discapacidades_empresas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_discapacidades_empresas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_discapacidades_tipos_discapacidades') && \Schema::hasColumn('personas_discapacidades_tipos_discapacidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_discapacidades_tipos_discapacidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_discapacidades_tipos_discapacidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_discapacidades_tipos_discapacidades') && \Schema::hasColumn('personas_discapacidades_tipos_discapacidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_discapacidades_tipos_discapacidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_discapacidades_tipos_discapacidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_misiones') && \Schema::hasColumn('personas_misiones', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_misiones', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_misiones` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('personas_misiones') && \Schema::hasColumn('personas_misiones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'personas_misiones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `personas_misiones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('planilla_oacs') && \Schema::hasColumn('planilla_oacs', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'planilla_oacs', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `planilla_oacs` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('planilla_oacs') && \Schema::hasColumn('planilla_oacs', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'planilla_oacs', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `planilla_oacs` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('preguntas_simples') && \Schema::hasColumn('preguntas_simples', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'preguntas_simples', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `preguntas_simples` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('preguntas_simples') && \Schema::hasColumn('preguntas_simples', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'preguntas_simples', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `preguntas_simples` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('presidente') && \Schema::hasColumn('presidente', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'presidente', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `presidente` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('presidente') && \Schema::hasColumn('presidente', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'presidente', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `presidente` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('rangos_dominios') && \Schema::hasColumn('rangos_dominios', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'rangos_dominios', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `rangos_dominios` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('rangos_dominios') && \Schema::hasColumn('rangos_dominios', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'rangos_dominios', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `rangos_dominios` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('regimenes_estudios') && \Schema::hasColumn('regimenes_estudios', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'regimenes_estudios', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `regimenes_estudios` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('regimenes_estudios') && \Schema::hasColumn('regimenes_estudios', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'regimenes_estudios', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `regimenes_estudios` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('renovacion_certificados') && \Schema::hasColumn('renovacion_certificados', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'renovacion_certificados', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `renovacion_certificados` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('renovacion_certificados') && \Schema::hasColumn('renovacion_certificados', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'renovacion_certificados', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `renovacion_certificados` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('sectores') && \Schema::hasColumn('sectores', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'sectores', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `sectores` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('sectores') && \Schema::hasColumn('sectores', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'sectores', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `sectores` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('sectores_empresas') && \Schema::hasColumn('sectores_empresas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'sectores_empresas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `sectores_empresas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('sectores_empresas') && \Schema::hasColumn('sectores_empresas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'sectores_empresas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `sectores_empresas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('sexos') && \Schema::hasColumn('sexos', 'id')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'sexos', 'id']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'bigint unsigned'
                        || $__curNullable !== 'no'
                        || $__curExtra !== 'auto_increment'
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `sexos` MODIFY COLUMN `id` bigint unsigned NOT NULL auto_increment;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('sexos') && \Schema::hasColumn('sexos', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'sexos', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `sexos` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('sexos') && \Schema::hasColumn('sexos', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'sexos', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `sexos` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('situaciones_laborales') && \Schema::hasColumn('situaciones_laborales', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'situaciones_laborales', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `situaciones_laborales` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('situaciones_laborales') && \Schema::hasColumn('situaciones_laborales', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'situaciones_laborales', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `situaciones_laborales` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('solicitantes_ayudas_tecnicas') && \Schema::hasColumn('solicitantes_ayudas_tecnicas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'solicitantes_ayudas_tecnicas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `solicitantes_ayudas_tecnicas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('solicitantes_ayudas_tecnicas') && \Schema::hasColumn('solicitantes_ayudas_tecnicas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'solicitantes_ayudas_tecnicas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `solicitantes_ayudas_tecnicas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('solicitudes_ayudas_tecnicas') && \Schema::hasColumn('solicitudes_ayudas_tecnicas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'solicitudes_ayudas_tecnicas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `solicitudes_ayudas_tecnicas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('solicitudes_ayudas_tecnicas') && \Schema::hasColumn('solicitudes_ayudas_tecnicas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'solicitudes_ayudas_tecnicas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `solicitudes_ayudas_tecnicas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('status') && \Schema::hasColumn('status', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'status', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `status` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('status') && \Schema::hasColumn('status', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'status', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `status` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('status_ayuda_tecnicas') && \Schema::hasColumn('status_ayuda_tecnicas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'status_ayuda_tecnicas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `status_ayuda_tecnicas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('status_ayuda_tecnicas') && \Schema::hasColumn('status_ayuda_tecnicas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'status_ayuda_tecnicas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `status_ayuda_tecnicas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('talleres') && \Schema::hasColumn('talleres', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'talleres', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `talleres` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('talleres') && \Schema::hasColumn('talleres', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'talleres', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `talleres` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_actividadcultural') && \Schema::hasColumn('tipo_actividadcultural', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_actividadcultural', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_actividadcultural` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_actividadcultural') && \Schema::hasColumn('tipo_actividadcultural', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_actividadcultural', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_actividadcultural` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_alergia') && \Schema::hasColumn('tipo_alergia', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_alergia', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_alergia` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_alergia') && \Schema::hasColumn('tipo_alergia', 'updated_by')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_alergia', 'updated_by']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'varchar(100)'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== 'utf8mb3'
                        || $__curCollation !== 'utf8mb3_unicode_ci') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_alergia` MODIFY COLUMN `updated_by` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_alergia') && \Schema::hasColumn('tipo_alergia', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_alergia', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_alergia` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_carreras') && \Schema::hasColumn('tipo_carreras', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_carreras', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_carreras` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_carreras') && \Schema::hasColumn('tipo_carreras', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_carreras', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_carreras` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_enfermedades') && \Schema::hasColumn('tipo_enfermedades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_enfermedades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_enfermedades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_enfermedades') && \Schema::hasColumn('tipo_enfermedades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_enfermedades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_enfermedades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_medicamentos') && \Schema::hasColumn('tipo_medicamentos', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_medicamentos', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_medicamentos` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_medicamentos') && \Schema::hasColumn('tipo_medicamentos', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_medicamentos', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_medicamentos` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_misiones') && \Schema::hasColumn('tipo_misiones', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_misiones', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_misiones` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_misiones') && \Schema::hasColumn('tipo_misiones', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_misiones', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_misiones` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_solicitud_ayuda_tecnicas') && \Schema::hasColumn('tipo_solicitud_ayuda_tecnicas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_solicitud_ayuda_tecnicas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_solicitud_ayuda_tecnicas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_solicitud_ayuda_tecnicas') && \Schema::hasColumn('tipo_solicitud_ayuda_tecnicas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_solicitud_ayuda_tecnicas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_solicitud_ayuda_tecnicas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_terapias') && \Schema::hasColumn('tipo_terapias', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_terapias', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_terapias` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipo_terapias') && \Schema::hasColumn('tipo_terapias', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipo_terapias', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipo_terapias` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipocentrosalud') && \Schema::hasColumn('tipocentrosalud', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipocentrosalud', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipocentrosalud` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipocentrosalud') && \Schema::hasColumn('tipocentrosalud', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipocentrosalud', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipocentrosalud` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipoprocedenciaagua') && \Schema::hasColumn('tipoprocedenciaagua', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipoprocedenciaagua', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipoprocedenciaagua` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipoprocedenciaagua') && \Schema::hasColumn('tipoprocedenciaagua', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipoprocedenciaagua', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipoprocedenciaagua` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipoprocedenciaelectricidad') && \Schema::hasColumn('tipoprocedenciaelectricidad', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipoprocedenciaelectricidad', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipoprocedenciaelectricidad` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipoprocedenciaelectricidad') && \Schema::hasColumn('tipoprocedenciaelectricidad', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipoprocedenciaelectricidad', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipoprocedenciaelectricidad` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tiporesiduos') && \Schema::hasColumn('tiporesiduos', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tiporesiduos', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tiporesiduos` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tiporesiduos') && \Schema::hasColumn('tiporesiduos', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tiporesiduos', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tiporesiduos` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_afectacion') && \Schema::hasColumn('tipos_afectacion', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_afectacion', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_afectacion` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_afectacion') && \Schema::hasColumn('tipos_afectacion', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_afectacion', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_afectacion` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_ayuda_tecnicas') && \Schema::hasColumn('tipos_ayuda_tecnicas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_ayuda_tecnicas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_ayuda_tecnicas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_ayuda_tecnicas') && \Schema::hasColumn('tipos_ayuda_tecnicas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_ayuda_tecnicas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_ayuda_tecnicas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_beneficio') && \Schema::hasColumn('tipos_beneficio', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_beneficio', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_beneficio` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_beneficio') && \Schema::hasColumn('tipos_beneficio', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_beneficio', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_beneficio` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_cedulas') && \Schema::hasColumn('tipos_cedulas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_cedulas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_cedulas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_cedulas') && \Schema::hasColumn('tipos_cedulas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_cedulas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_cedulas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_competencias') && \Schema::hasColumn('tipos_competencias', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_competencias', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_competencias` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_competencias') && \Schema::hasColumn('tipos_competencias', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_competencias', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_competencias` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_condicion') && \Schema::hasColumn('tipos_condicion', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_condicion', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_condicion` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_condicion') && \Schema::hasColumn('tipos_condicion', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_condicion', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_condicion` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_discapacidad_especifica') && \Schema::hasColumn('tipos_discapacidad_especifica', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_discapacidad_especifica', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_discapacidad_especifica` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_discapacidad_especifica') && \Schema::hasColumn('tipos_discapacidad_especifica', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_discapacidad_especifica', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_discapacidad_especifica` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_discapacidad_general') && \Schema::hasColumn('tipos_discapacidad_general', 'id')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_discapacidad_general', 'id']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'bigint unsigned'
                        || $__curNullable !== 'no'
                        || $__curExtra !== 'auto_increment'
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_discapacidad_general` MODIFY COLUMN `id` bigint unsigned NOT NULL auto_increment;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_discapacidad_general') && \Schema::hasColumn('tipos_discapacidad_general', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_discapacidad_general', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_discapacidad_general` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_discapacidad_general') && \Schema::hasColumn('tipos_discapacidad_general', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_discapacidad_general', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_discapacidad_general` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_discapacidades') && \Schema::hasColumn('tipos_discapacidades', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_discapacidades', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_discapacidades` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_discapacidades') && \Schema::hasColumn('tipos_discapacidades', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_discapacidades', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_discapacidades` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_empresas') && \Schema::hasColumn('tipos_empresas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_empresas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_empresas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_empresas') && \Schema::hasColumn('tipos_empresas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_empresas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_empresas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_intervencion') && \Schema::hasColumn('tipos_intervencion', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_intervencion', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_intervencion` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_intervencion') && \Schema::hasColumn('tipos_intervencion', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_intervencion', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_intervencion` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_jornadas') && \Schema::hasColumn('tipos_jornadas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_jornadas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_jornadas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_jornadas') && \Schema::hasColumn('tipos_jornadas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_jornadas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_jornadas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_registro_ayuda_tecnicas') && \Schema::hasColumn('tipos_registro_ayuda_tecnicas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_registro_ayuda_tecnicas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_registro_ayuda_tecnicas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_registro_ayuda_tecnicas') && \Schema::hasColumn('tipos_registro_ayuda_tecnicas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_registro_ayuda_tecnicas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_registro_ayuda_tecnicas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_rif') && \Schema::hasColumn('tipos_rif', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_rif', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_rif` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_rif') && \Schema::hasColumn('tipos_rif', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_rif', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_rif` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_sector_empresa') && \Schema::hasColumn('tipos_sector_empresa', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_sector_empresa', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_sector_empresa` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_sector_empresa') && \Schema::hasColumn('tipos_sector_empresa', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_sector_empresa', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_sector_empresa` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_solicitud_ayuda_tecnicas') && \Schema::hasColumn('tipos_solicitud_ayuda_tecnicas', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_solicitud_ayuda_tecnicas', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_solicitud_ayuda_tecnicas` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_solicitud_ayuda_tecnicas') && \Schema::hasColumn('tipos_solicitud_ayuda_tecnicas', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_solicitud_ayuda_tecnicas', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_solicitud_ayuda_tecnicas` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_supervicion') && \Schema::hasColumn('tipos_supervicion', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_supervicion', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_supervicion` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_supervicion') && \Schema::hasColumn('tipos_supervicion', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_supervicion', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_supervicion` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_terapias') && \Schema::hasColumn('tipos_terapias', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_terapias', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_terapias` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_terapias') && \Schema::hasColumn('tipos_terapias', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_terapias', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_terapias` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_usuarios') && \Schema::hasColumn('tipos_usuarios', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_usuarios', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_usuarios` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_usuarios') && \Schema::hasColumn('tipos_usuarios', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_usuarios', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_usuarios` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_voceros') && \Schema::hasColumn('tipos_voceros', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_voceros', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_voceros` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipos_voceros') && \Schema::hasColumn('tipos_voceros', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipos_voceros', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipos_voceros` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tiposervicio') && \Schema::hasColumn('tiposervicio', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tiposervicio', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tiposervicio` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tiposervicio') && \Schema::hasColumn('tiposervicio', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tiposervicio', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tiposervicio` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipotenencia') && \Schema::hasColumn('tipotenencia', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipotenencia', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipotenencia` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipotenencia') && \Schema::hasColumn('tipotenencia', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipotenencia', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipotenencia` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipovia') && \Schema::hasColumn('tipovia', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipovia', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipovia` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipovia') && \Schema::hasColumn('tipovia', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipovia', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipovia` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipovivienda') && \Schema::hasColumn('tipovivienda', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipovivienda', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipovivienda` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipovivienda') && \Schema::hasColumn('tipovivienda', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipovivienda', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipovivienda` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipozona') && \Schema::hasColumn('tipozona', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipozona', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipozona` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('tipozona') && \Schema::hasColumn('tipozona', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'tipozona', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `tipozona` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('url_declaraciones_denuncias') && \Schema::hasColumn('url_declaraciones_denuncias', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'url_declaraciones_denuncias', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `url_declaraciones_denuncias` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('url_declaraciones_denuncias') && \Schema::hasColumn('url_declaraciones_denuncias', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'url_declaraciones_denuncias', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `url_declaraciones_denuncias` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('voceros') && \Schema::hasColumn('voceros', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'voceros', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `voceros` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('voceros') && \Schema::hasColumn('voceros', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'voceros', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `voceros` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('voceros_comites_comunitarios') && \Schema::hasColumn('voceros_comites_comunitarios', 'created_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'voceros_comites_comunitarios', 'created_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `voceros_comites_comunitarios` MODIFY COLUMN `created_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            if (\Schema::hasTable('voceros_comites_comunitarios') && \Schema::hasColumn('voceros_comites_comunitarios', 'updated_at')) {
                $__db = \DB::connection()->getDatabaseName();
                $__cur = \DB::selectOne("SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?", [$__db, 'voceros_comites_comunitarios', 'updated_at']);
                if ($__cur) {
                    $__curType = strtolower((string) $__cur->COLUMN_TYPE);
                    $__curNullable = strtolower((string) $__cur->IS_NULLABLE);
                    $__curExtra = strtolower((string) ($__cur->EXTRA ?? ''));
                    $__curDefault = (string) ($__cur->COLUMN_DEFAULT ?? '');
                    $__curCharset = strtolower((string) ($__cur->CHARACTER_SET_NAME ?? ''));
                    $__curCollation = strtolower((string) ($__cur->COLLATION_NAME ?? ''));
                    if ($__curType !== 'timestamp'
                        || $__curNullable !== 'yes'
                        || $__curExtra !== ''
                        || $__curDefault !== ''
                        || $__curCharset !== ''
                        || $__curCollation !== '') {
                        try {
                            \DB::statement("ALTER TABLE `voceros_comites_comunitarios` MODIFY COLUMN `updated_at` timestamp NULL;");
                        } catch (\Throwable $e) {
                            // Ignore failures here; typically caused by existing FKs/incompatible types.
                            // The remaining diffs can be handled manually or with a dedicated FK-drop/recreate step.
                        }
                    }
                }
            }
            
            // View: personascertificasmmmm
            try {
                \DB::statement("DROP VIEW IF EXISTS `personascertificasmmmm`;");
                \DB::statement("CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `personascertificasmmmm` AS select `personas_discapacidades`.`cedula` AS `cedula`,`personas_discapacidades`.`nombres` AS `nombres`,`personas_discapacidades`.`apellidos` AS `apellidos`,`personas_certificadas`.`numero_certificado` AS `Numerocertificado`,`estados`.`nombre` AS `estado`,`municipios`.`nombre` AS `municipio`,`parroquias`.`nombre` AS `parroquia` from ((((`personas_certificadas` left join `personas_discapacidades` on((`personas_certificadas`.`personas_discapacidad_id` = `personas_discapacidades`.`id`))) left join `estados` on((`estados`.`id` = `personas_discapacidades`.`estado_id`))) left join `municipios` on((`municipios`.`id` = `personas_discapacidades`.`municipio_id`))) left join `parroquias` on((`personas_discapacidades`.`parroquia_id` = `parroquias`.`id`))) where (`personas_certificadas`.`created_at` between _utf8mb3'1998-01-01' and _utf8mb3'2016-02-16')");
            } catch (\Throwable $e) {
                // Ignore invalid view until dependent columns/tables are present
            }
            
            // View: users
            try {
                \DB::statement("DROP VIEW IF EXISTS `users`;");
                \DB::statement("CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `users` AS select `fos_user`.`id` AS `id`,`fos_user`.`username` AS `username`,`fos_user`.`username_canonical` AS `username_canonical`,`fos_user`.`email` AS `email`,`fos_user`.`email_canonical` AS `email_canonical`,`fos_user`.`enabled` AS `enabled`,`fos_user`.`salt` AS `salt`,`fos_user`.`password` AS `password`,`fos_user`.`last_login` AS `last_login`,`fos_user`.`confirmation_token` AS `confirmation_token`,`fos_user`.`password_requested_at` AS `password_requested_at`,`fos_user`.`first_name` AS `first_name`,`fos_user`.`last_name` AS `last_name`,`fos_user`.`id_estado` AS `id_estado`,`fos_user`.`roles` AS `roles`,`fos_user`.`empresa_id` AS `empresa_id`,`fos_user`.`role_id` AS `role_id`,`fos_user`.`cedula` AS `cedula`,`fos_user`.`country_id` AS `country_id`,`fos_user`.`municipality_id` AS `municipality_id`,`fos_user`.`parishe_id` AS `parishe_id`,`fos_user`.`position_id` AS `position_id`,`fos_user`.`providence_administrative` AS `providence_administrative`,`fos_user`.`providence_date` AS `providence_date`,`fos_user`.`inspection_unit_id` AS `inspection_unit_id`,`fos_user`.`colour` AS `colour`,`fos_user`.`signature_path` AS `signature_path`,`fos_user`.`ong_id` AS `ong_id`,`fos_user`.`persona_discapacidad_id` AS `persona_discapacidad_id`,`fos_user`.`created_at` AS `created_at`,`fos_user`.`updated_at` AS `updated_at`,`fos_user`.`deleted_at` AS `deleted_at` from `fos_user`");
            } catch (\Throwable $e) {
                // Ignore invalid view until dependent columns/tables are present
            }
            
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    public function down(): void
    {
            // Intencionalmente vacío para no borrar datos en prod
    }
};