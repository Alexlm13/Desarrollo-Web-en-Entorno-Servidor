<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212180006 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE linea_pedido (id INT AUTO_INCREMENT NOT NULL, cantidad INT NOT NULL, pedido_id INT NOT NULL, articulo_id INT NOT NULL, INDEX IDX_183C31654854653A (pedido_id), INDEX IDX_183C31652DBC2FC9 (articulo_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE linea_pedido ADD CONSTRAINT FK_183C31654854653A FOREIGN KEY (pedido_id) REFERENCES pedido (id)');
        $this->addSql('ALTER TABLE linea_pedido ADD CONSTRAINT FK_183C31652DBC2FC9 FOREIGN KEY (articulo_id) REFERENCES articulo (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE linea_pedido DROP FOREIGN KEY FK_183C31654854653A');
        $this->addSql('ALTER TABLE linea_pedido DROP FOREIGN KEY FK_183C31652DBC2FC9');
        $this->addSql('DROP TABLE linea_pedido');
    }
}
