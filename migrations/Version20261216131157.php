<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261216131157 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contrat (id INT AUTO_INCREMENT NOT NULL, student_id INT DEFAULT NULL, tutor_id INT DEFAULT NULL, organisation_id INT DEFAULT NULL, status INT DEFAULT 0 NOT NULL, deplacement TINYINT(1) NOT NULL, transport_fee_taken TINYINT(1) NOT NULL, lunch_taken TINYINT(1) NOT NULL, host_taken TINYINT(1) NOT NULL, bonus TINYINT(1) NOT NULL, work_hours JSON DEFAULT NULL COMMENT \'(DC2Type:json)\', planned_activities LONGTEXT DEFAULT NULL, sharing_token VARCHAR(64) DEFAULT NULL, token_exp_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', pdf_signed VARCHAR(255) DEFAULT NULL, pdf_unsigned VARCHAR(255) DEFAULT NULL, address_internship VARCHAR(255) DEFAULT NULL, postal_code_internship VARCHAR(10) DEFAULT NULL, city_internship VARCHAR(100) DEFAULT NULL, country_internship VARCHAR(100) DEFAULT NULL, UNIQUE INDEX UNIQ_603499935A8F4B7A (sharing_token), INDEX IDX_60349993CB944F1A (student_id), INDEX IDX_60349993208F64F1 (tutor_id), INDEX IDX_603499939E6B1585 (organisation_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE contrat_dates (id INT AUTO_INCREMENT NOT NULL, contrat_id INT NOT NULL, start_date DATE DEFAULT NULL COMMENT \'(DC2Type:date_immutable)\', end_date DATE DEFAULT NULL COMMENT \'(DC2Type:date_immutable)\', INDEX IDX_5136A0D81823061F (contrat_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE email_domain (id INT AUTO_INCREMENT NOT NULL, audience VARCHAR(255) NOT NULL, domain VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_AUDIENCE (audience), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE internship_date (id INT AUTO_INCREMENT NOT NULL, level_id INT NOT NULL, start_date DATE NOT NULL COMMENT \'(DC2Type:date_immutable)\', end_date DATE NOT NULL COMMENT \'(DC2Type:date_immutable)\', INDEX IDX_E9B0A9AC5FB14BA7 (level_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE level (id INT AUTO_INCREMENT NOT NULL, level_code VARCHAR(20) NOT NULL, level_name VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_LEVEL_CODE (level_code), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE organisation (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(180) NOT NULL, address_hq VARCHAR(255) DEFAULT NULL, postal_code_hq VARCHAR(10) DEFAULT NULL, city_hq VARCHAR(100) DEFAULT NULL, country_hq VARCHAR(100) DEFAULT NULL, website VARCHAR(255) DEFAULT NULL, siret VARCHAR(14) DEFAULT NULL, resp_name VARCHAR(100) DEFAULT NULL, resp_function VARCHAR(100) DEFAULT NULL, resp_email VARCHAR(180) DEFAULT NULL, resp_phone VARCHAR(20) DEFAULT NULL, insurance_name VARCHAR(180) DEFAULT NULL, insurance_contract VARCHAR(100) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE parameters (id INT AUTO_INCREMENT NOT NULL, provisor_name VARCHAR(100) DEFAULT NULL, provisor_email VARCHAR(180) DEFAULT NULL, ddfpt_name VARCHAR(100) DEFAULT NULL, ddfpt_tel VARCHAR(20) DEFAULT NULL, ddfpt_email VARCHAR(180) DEFAULT NULL, email_format_student VARCHAR(255) DEFAULT NULL, email_format_prof VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE professor (id INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE professor_level (id INT AUTO_INCREMENT NOT NULL, professor_id INT NOT NULL, level_id INT NOT NULL, referent TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_PROFESSOR_LEVEL (professor_id, level_id), INDEX IDX_129D61E87D2D84D5 (professor_id), INDEX IDX_129D61E85FB14BA7 (level_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reset_password_request (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, selector VARCHAR(20) NOT NULL, hashed_token VARCHAR(100) NOT NULL, requested_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', expires_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_7CE748AA76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE student (id INT NOT NULL, level_id INT DEFAULT NULL, personal_email VARCHAR(180) DEFAULT NULL, INDEX IDX_B723AF335FB14BA7 (level_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE tutor (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, tel_mobile VARCHAR(20) DEFAULT NULL, tel_other VARCHAR(20) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_60349993CB944F1A FOREIGN KEY (student_id) REFERENCES student (id)');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_60349993208F64F1 FOREIGN KEY (tutor_id) REFERENCES tutor (id)');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_603499939E6B1585 FOREIGN KEY (organisation_id) REFERENCES organisation (id)');
        $this->addSql('ALTER TABLE contrat_dates ADD CONSTRAINT FK_5136A0D81823061F FOREIGN KEY (contrat_id) REFERENCES contrat (id)');
        $this->addSql('ALTER TABLE internship_date ADD CONSTRAINT FK_E9B0A9AC5FB14BA7 FOREIGN KEY (level_id) REFERENCES level (id)');
        $this->addSql('ALTER TABLE professor ADD CONSTRAINT FK_790DD7E3BF396750 FOREIGN KEY (id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE professor_level ADD CONSTRAINT FK_129D61E87D2D84D5 FOREIGN KEY (professor_id) REFERENCES professor (id)');
        $this->addSql('ALTER TABLE professor_level ADD CONSTRAINT FK_129D61E85FB14BA7 FOREIGN KEY (level_id) REFERENCES level (id)');
        $this->addSql('ALTER TABLE reset_password_request ADD CONSTRAINT FK_7CE748AA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE student ADD CONSTRAINT FK_B723AF33BF396750 FOREIGN KEY (id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE student ADD CONSTRAINT FK_B723AF335FB14BA7 FOREIGN KEY (level_id) REFERENCES level (id)');
        $this->addSql('ALTER TABLE user ADD nom VARCHAR(100) DEFAULT NULL, ADD prenom VARCHAR(100) DEFAULT NULL, ADD is_verified TINYINT(1) NOT NULL, ADD discr VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_60349993CB944F1A');
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_60349993208F64F1');
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_603499939E6B1585');
        $this->addSql('ALTER TABLE contrat_dates DROP FOREIGN KEY FK_5136A0D81823061F');
        $this->addSql('ALTER TABLE internship_date DROP FOREIGN KEY FK_E9B0A9AC5FB14BA7');
        $this->addSql('ALTER TABLE professor DROP FOREIGN KEY FK_790DD7E3BF396750');
        $this->addSql('ALTER TABLE professor_level DROP FOREIGN KEY FK_129D61E87D2D84D5');
        $this->addSql('ALTER TABLE professor_level DROP FOREIGN KEY FK_129D61E85FB14BA7');
        $this->addSql('ALTER TABLE reset_password_request DROP FOREIGN KEY FK_7CE748AA76ED395');
        $this->addSql('ALTER TABLE student DROP FOREIGN KEY FK_B723AF33BF396750');
        $this->addSql('ALTER TABLE student DROP FOREIGN KEY FK_B723AF335FB14BA7');
        $this->addSql('DROP TABLE contrat');
        $this->addSql('DROP TABLE contrat_dates');
        $this->addSql('DROP TABLE email_domain');
        $this->addSql('DROP TABLE internship_date');
        $this->addSql('DROP TABLE level');
        $this->addSql('DROP TABLE organisation');
        $this->addSql('DROP TABLE parameters');
        $this->addSql('DROP TABLE professor');
        $this->addSql('DROP TABLE professor_level');
        $this->addSql('DROP TABLE reset_password_request');
        $this->addSql('DROP TABLE student');
        $this->addSql('DROP TABLE tutor');
        $this->addSql('ALTER TABLE user DROP nom, DROP prenom, DROP is_verified, DROP discr');
    }
}
