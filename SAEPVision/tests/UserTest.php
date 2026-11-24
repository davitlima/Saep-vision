<?php

use PHPUnit\Framework\TestCase;

use Controller\UserController;
use Model\User;

class UserTest extends TestCase {

    //  banco fake para testes
    private $mockUserModel;
    private $userController;

    protected function setUp(): void
    {
        $_SESSION = [];

        $this->mockUserModel = $this->createMock(User::class);

        $this->userController = new UserController($this->mockUserModel);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_be_able_to_sign_in() {
    
        $this->mockUserModel->method('getUserByEmail')->willReturn([
            "id" => 4,
            "name" => "usuario1",
            "type" => "usuario",
            "password" => password_hash("123456", PASSWORD_DEFAULT)
        ]);

        $result = $this->userController->login("usuario1@gmail.com", "123456");

        $this->assertTrue($result);
        $this->assertEquals(4, $_SESSION['id']);
        $this->assertEquals("usuario1", $_SESSION['name']);
        $this->assertEquals("usuario", $_SESSION['type']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_shouldnt_be_able_to_sign_in_with_wrong_password() {
    
        $this->mockUserModel->method('getUserByEmail')->willReturn([
            "id" => 4,
            "name" => "usuario1",
            "type" => "usuario",
            "password" => password_hash("123456", PASSWORD_DEFAULT)
        ]);

        $result = $this->userController->login("usuario1@gmail.com", "senhaerrada");

        $this->assertFalse($result);
        $this->assertArrayNotHasKey('id', $_SESSION);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_shouldnt_be_able_to_sign_in_with_unknown_user() {
    
        $this->mockUserModel->method('getUserByEmail')->willReturn(false);

        $this->assertFalse($this->userController->login("naoexiste@gmail.com", "123456"));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_shouldnt_be_able_to_sign_in_with_invalid_email_or_empty_password() {
    
        $this->assertFalse($this->userController->login("email-invalido", "123456"));
        $this->assertFalse($this->userController->login("", "123456"));
        $this->assertFalse($this->userController->login("usuario1@gmail.com", ""));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_verify_if_is_logged_in() {
    
        $this->assertFalse($this->userController->isLoggedIn());

        $_SESSION['id'] = 1;

        $this->assertTrue($this->userController->isLoggedIn());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function only_photographers_should_be_identified_as_photographers() {
    
        $_SESSION['id'] = 1;
        $_SESSION['type'] = 'fotografo';
        $this->assertTrue($this->userController->isPhotographer());

        $_SESSION['type'] = 'usuario';
        $this->assertFalse($this->userController->isPhotographer());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_be_able_to_sign_out() {
    
        $_SESSION['id'] = 1;

        $this->userController->logout();

        $this->assertFalse($this->userController->isLoggedIn());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_validate_photographer_name_format() {
    
        $this->assertTrue($this->userController->validatePhotographerName("fotografo1"));
        $this->assertTrue($this->userController->validatePhotographerName("fotografo_1"));
        $this->assertFalse($this->userController->validatePhotographerName("<script>"));
        $this->assertFalse($this->userController->validatePhotographerName(""));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_find_an_existing_photographer() {
    
        $this->mockUserModel->method('getPhotographerByName')->willReturn(["id" => 1, "name" => "fotografo1"]);

        $result = $this->userController->searchPhotographer("fotografo1");

        $this->assertNull($result['message']);
        $this->assertEquals(1, $result['photographer']['id']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_show_an_error_when_photographer_does_not_exist() {
    
        $this->mockUserModel->method('getPhotographerByName')->willReturn(false);

        $result = $this->userController->searchPhotographer("fotografo99");

        $this->assertNull($result['photographer']);
        $this->assertEquals("Fotógrafo não encontrado", $result['message']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_add_the_photo_folder_to_user_data() {
    
        $this->mockUserModel->method('getUserInfo')->willReturn([
            "id" => 1, "name" => "fotografo1", "photo" => "fotografo1.jpg", "type" => "fotografo"
        ]);

        $user = $this->userController->getUserData(1);

        $this->assertEquals("storage/uploads/usuarios/fotografo1.jpg", $user['photo']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_import_users_from_the_csv_file() {
    
        $this->mockUserModel->method('importUser')->willReturn(true);

        $imported = $this->userController->importUsers(__DIR__ . '/../dados/tb_usuario.csv');

        $this->assertEquals(6, $imported);
    }
}
