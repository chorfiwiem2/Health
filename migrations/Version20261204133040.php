<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261204133040 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE event (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, event_date DATETIME NOT NULL, location VARCHAR(255) NOT NULL, administrator_id INT NOT NULL, INDEX IDX_3BAE0AA74B09E92C (administrator_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE event ADD CONSTRAINT FK_3BAE0AA74B09E92C FOREIGN KEY (administrator_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE meal ADD nutritionplan_id INT NOT NULL');
        $this->addSql('ALTER TABLE meal ADD CONSTRAINT FK_9EF68E9CC74D884 FOREIGN KEY (nutritionplan_id) REFERENCES nutrition_plan (id)');
        $this->addSql('CREATE INDEX IDX_9EF68E9CC74D884 ON meal (nutritionplan_id)');
        $this->addSql('ALTER TABLE nutrition_plan ADD nutritionist_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE nutrition_plan ADD CONSTRAINT FK_F660B5EEBE035A4B FOREIGN KEY (nutritionist_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_F660B5EEBE035A4B ON nutrition_plan (nutritionist_id)');
        $this->addSql('ALTER TABLE program_exercise ADD fitnessprogram_id INT NOT NULL, ADD exercise_id INT NOT NULL');
        $this->addSql('ALTER TABLE program_exercise ADD CONSTRAINT FK_2FEF2929C8989643 FOREIGN KEY (fitnessprogram_id) REFERENCES fitness_program (id)');
        $this->addSql('ALTER TABLE program_exercise ADD CONSTRAINT FK_2FEF2929E934951A FOREIGN KEY (exercise_id) REFERENCES exercise (id)');
        $this->addSql('CREATE INDEX IDX_2FEF2929C8989643 ON program_exercise (fitnessprogram_id)');
        $this->addSql('CREATE INDEX IDX_2FEF2929E934951A ON program_exercise (exercise_id)');
        $this->addSql('ALTER TABLE reservation ADD trainingsession_id INT NOT NULL');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C84955422F2E36 FOREIGN KEY (trainingsession_id) REFERENCES training_session (id)');
        $this->addSql('CREATE INDEX IDX_42C84955422F2E36 ON reservation (trainingsession_id)');
        $this->addSql('ALTER TABLE review ADD author_id INT NOT NULL, ADD fitnessprogram_id INT DEFAULT NULL, ADD trainingsession_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C6F675F31B FOREIGN KEY (author_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C6C8989643 FOREIGN KEY (fitnessprogram_id) REFERENCES fitness_program (id)');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C6422F2E36 FOREIGN KEY (trainingsession_id) REFERENCES training_session (id)');
        $this->addSql('CREATE INDEX IDX_794381C6F675F31B ON review (author_id)');
        $this->addSql('CREATE INDEX IDX_794381C6C8989643 ON review (fitnessprogram_id)');
        $this->addSql('CREATE INDEX IDX_794381C6422F2E36 ON review (trainingsession_id)');
        $this->addSql('ALTER TABLE subscription ADD subscriber_id INT NOT NULL, ADD subscriptionplan_id INT NOT NULL');
        $this->addSql('ALTER TABLE subscription ADD CONSTRAINT FK_A3C664D37808B1AD FOREIGN KEY (subscriber_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE subscription ADD CONSTRAINT FK_A3C664D3D85CFD9F FOREIGN KEY (subscriptionplan_id) REFERENCES subscription_plan (id)');
        $this->addSql('CREATE INDEX IDX_A3C664D37808B1AD ON subscription (subscriber_id)');
        $this->addSql('CREATE INDEX IDX_A3C664D3D85CFD9F ON subscription (subscriptionplan_id)');
        $this->addSql('ALTER TABLE training_session ADD trainer_id INT NOT NULL');
        $this->addSql('ALTER TABLE training_session ADD CONSTRAINT FK_D7A45DAFB08EDF6 FOREIGN KEY (trainer_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_D7A45DAFB08EDF6 ON training_session (trainer_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE event DROP FOREIGN KEY FK_3BAE0AA74B09E92C');
        $this->addSql('DROP TABLE event');
        $this->addSql('ALTER TABLE meal DROP FOREIGN KEY FK_9EF68E9CC74D884');
        $this->addSql('DROP INDEX IDX_9EF68E9CC74D884 ON meal');
        $this->addSql('ALTER TABLE meal DROP nutritionplan_id');
        $this->addSql('ALTER TABLE nutrition_plan DROP FOREIGN KEY FK_F660B5EEBE035A4B');
        $this->addSql('DROP INDEX IDX_F660B5EEBE035A4B ON nutrition_plan');
        $this->addSql('ALTER TABLE nutrition_plan DROP nutritionist_id');
        $this->addSql('ALTER TABLE program_exercise DROP FOREIGN KEY FK_2FEF2929C8989643');
        $this->addSql('ALTER TABLE program_exercise DROP FOREIGN KEY FK_2FEF2929E934951A');
        $this->addSql('DROP INDEX IDX_2FEF2929C8989643 ON program_exercise');
        $this->addSql('DROP INDEX IDX_2FEF2929E934951A ON program_exercise');
        $this->addSql('ALTER TABLE program_exercise DROP fitnessprogram_id, DROP exercise_id');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C84955422F2E36');
        $this->addSql('DROP INDEX IDX_42C84955422F2E36 ON reservation');
        $this->addSql('ALTER TABLE reservation DROP trainingsession_id');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C6F675F31B');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C6C8989643');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C6422F2E36');
        $this->addSql('DROP INDEX IDX_794381C6F675F31B ON review');
        $this->addSql('DROP INDEX IDX_794381C6C8989643 ON review');
        $this->addSql('DROP INDEX IDX_794381C6422F2E36 ON review');
        $this->addSql('ALTER TABLE review DROP author_id, DROP fitnessprogram_id, DROP trainingsession_id');
        $this->addSql('ALTER TABLE subscription DROP FOREIGN KEY FK_A3C664D37808B1AD');
        $this->addSql('ALTER TABLE subscription DROP FOREIGN KEY FK_A3C664D3D85CFD9F');
        $this->addSql('DROP INDEX IDX_A3C664D37808B1AD ON subscription');
        $this->addSql('DROP INDEX IDX_A3C664D3D85CFD9F ON subscription');
        $this->addSql('ALTER TABLE subscription DROP subscriber_id, DROP subscriptionplan_id');
        $this->addSql('ALTER TABLE training_session DROP FOREIGN KEY FK_D7A45DAFB08EDF6');
        $this->addSql('DROP INDEX IDX_D7A45DAFB08EDF6 ON training_session');
        $this->addSql('ALTER TABLE training_session DROP trainer_id');
    }
}
