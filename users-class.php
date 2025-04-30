<?php
    declare(strict_types = 1);
    

    class users {
        public int $id_;
        public string $username_;
        public string $name_;
        public string $email_;
        public string $password_;
        public bool $is_admin;
        public string $created_at;

        public function _constructor(int $id_, string $username_, string $name_, string $email_, string $password_, bool $is_admin, string $created_at) {
            $this->id_ = $id_;
            $this->username_ = $username_;
            $this->name_ = $name_;
            $this->email_ = $email_;
            $this->password_ = $password_;
            $this->is_admin = $is_admin;
            $this->created_at = $created_at;
        }

        public function divideName(): string {
            $result = '';

            $names = explode(" ", $this->name);
            if (count($names) > 1) {
                $result = $names[0] . " " . $names[count($names) - 1];
            }
            else {
                $result = $names[0];
            }

            return $result;
        }

        static function getUserFromId(PDO $db, int $id): User {
            $stmt = $db->prepare('SELECT * FROM users WHERE id_ = ?');
            $stmt->execute([$id]);
            $user = $stmt->fetch();

            return new users(intval($user['id_']), $user['username_'], $user['name_'], $user['email_'], $user['password_'], boolval($user['is_admin']), $user['created_at']);
        }

        static function getUserFromLoginInfo (PDO $db, string $email, string $password): ?User {
            $stmt = $db->prepare('SELECT * FROM users WHERE email_ = ?');
            $stmt->execute([strtolower($email)]);
            $user = $stmt->fetch();

            if($user !== false && password_verify($password, $user['password_'])) {
                return new users(intval($user['id_']), $user['username_'], $user['name_'], $user['email_'], $user['password_'], boolval($user['is_admin']), $user['created_at']);
            }

            else {
                return null;
            }
        }

                

}
?>