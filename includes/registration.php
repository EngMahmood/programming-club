<?php
class Registration
{
    private array $data;
    private ?string $avatarPath;

    public function __construct(array $data, ?string $avatarPath = null)
    {
        $this->data = $data;
        $this->avatarPath = $avatarPath;
    }

    public function firstName(): string
    {
        $parts = preg_split('/\s+/', trim($this->data['full_name'] ?? ''));
        return $parts[0] ?? 'عضو';
    }

    public function save(PDO $pdo): int
    {
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('
                INSERT INTO members (
                    full_name, student_id, email, phone, birth_date,
                    major, year, fav_lang, github, hours, team_size,
                    badge_color, reason, avatar
                ) VALUES (
                    :full_name, :student_id, :email, :phone, :birth_date,
                    :major, :year, :fav_lang, :github, :hours, :team_size,
                    :badge_color, :reason, :avatar
                )
            ');

            $stmt->execute([
                ':full_name' => $this->data['full_name'],
                ':student_id' => $this->data['student_id'],
                ':email' => $this->data['email'],
                ':phone' => $this->data['phone'] !== '' ? $this->data['phone'] : null,
                ':birth_date' => $this->data['birth_date'] !== '' ? $this->data['birth_date'] : null,
                ':major' => $this->data['major'],
                ':year' => (int) $this->data['year'],
                ':fav_lang' => $this->data['fav_lang'] !== '' ? $this->data['fav_lang'] : null,
                ':github' => $this->data['github'] !== '' ? $this->data['github'] : null,
                ':hours' => (int) $this->data['hours'],
                ':team_size' => (int) $this->data['team_size'],
                ':badge_color' => $this->data['badge_color'] !== '' ? $this->data['badge_color'] : '#1e3a8a',
                ':reason' => $this->data['reason'] !== '' ? $this->data['reason'] : null,
                ':avatar' => $this->avatarPath,
            ]);

            $memberId = (int) $pdo->lastInsertId();

            if (!empty($this->data['workshops'])) {
                $lookup = $pdo->prepare('SELECT id FROM workshops WHERE slug = ?');
                $insertReg = $pdo->prepare('
                    INSERT IGNORE INTO registrations (member_id, workshop_id)
                    VALUES (:member_id, :workshop_id)
                ');

                foreach ($this->data['workshops'] as $slug) {
                    $lookup->execute([$slug]);
                    $workshopId = $lookup->fetchColumn();
                    if ($workshopId) {
                        $insertReg->execute([
                            ':member_id' => $memberId,
                            ':workshop_id' => (int) $workshopId,
                        ]);
                    }
                }
            }

            $pdo->commit();
            return $memberId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
