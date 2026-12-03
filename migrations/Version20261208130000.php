<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261208130000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Adds demo warehouses and products.';
    }

    public function up(Schema $schema): void
    {
        if ((int) $this->connection->fetchOne('SELECT COUNT(*) FROM warehouse') > 0) {
            return;
        }

        $this->addSql("INSERT INTO warehouse (name, address) VALUES ('Центральный', 'ул. Тверская, 12, Москва'), ('Северный', 'пр. Ленинградский, 45, Санкт-Петербург')");
        $this->addSql("INSERT INTO product (name, description, price, weight, warehouse_id) SELECT 'Ноутбук', 'Ультрабук 14 дюймов, 16 ГБ ОЗУ.', 89990.00, 1.450, id FROM warehouse WHERE name = 'Центральный'");
        $this->addSql("INSERT INTO product (name, description, price, weight, warehouse_id) SELECT 'Монитор', '27 дюймов, IPS, 2K.', 21500.50, 4.800, id FROM warehouse WHERE name = 'Центральный'");
        $this->addSql("INSERT INTO product (name, description, price, weight, warehouse_id) SELECT 'Клавиатура', 'Механическая, русская раскладка.', 4990.00, 0.900, id FROM warehouse WHERE name = 'Северный'");
        $this->addSql("INSERT INTO product (name, description, price, weight, warehouse_id) SELECT 'Мышь', 'Беспроводная, бесшумная.', 1290.00, 0.085, id FROM warehouse WHERE name = 'Северный'");
    }

    public function down(Schema $schema): void
    {
        $this->addSql("DELETE FROM product WHERE name IN ('Ноутбук', 'Монитор', 'Клавиатура', 'Мышь')");
        $this->addSql("DELETE FROM warehouse WHERE name IN ('Центральный', 'Северный')");
    }
}
