<?php

use PHPUnit\Framework\TestCase;

use Controller\PublicationController;
use Model\Publication;

class PublicationTest extends TestCase {

    private $mockPublicationModel;
    private $publicationController;

    protected function setUp(): void {
    
        $this->mockPublicationModel = $this->createMock(Publication::class);

        $this->publicationController = new PublicationController($this->mockPublicationModel);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_accept_valid_title_and_place() {
    
        $this->assertNull($this->publicationController->validateData("Dedo de Deus", "Rio de Janeiro"));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_shouldnt_accept_empty_title_or_place() {
    
        $this->assertEquals(
            "O título da imagem é obrigatório.",
            $this->publicationController->validateData("", "Rio de Janeiro")
        );

        $this->assertEquals(
            "O local onde a foto foi tirada é obrigatório.",
            $this->publicationController->validateData("Dedo de Deus", "   ")
        );
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_shouldnt_create_a_publication_without_image() {
    
        $result = $this->publicationController->createPublication(
            "Dedo de Deus",
            "Rio de Janeiro",
            ['error' => UPLOAD_ERR_NO_FILE],
            1
        );

        $this->assertFalse($result['success']);
        $this->assertEquals("Selecione uma imagem.", $result['message']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_shouldnt_create_a_publication_with_invalid_image() {
    
        $result = $this->publicationController->createPublication(
            "Dedo de Deus",
            "Rio de Janeiro",
            ['error' => UPLOAD_ERR_PARTIAL, 'size' => 100, 'tmp_name' => ''],
            1
        );

        $this->assertFalse($result['success']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_list_publications_with_photo_path_and_correct_types() {
    
        $this->mockPublicationModel->method('listPublications')->willReturn([
            [
                "id" => 1, "title" => "Cidade ao anoitecer", "place" => "São Paulo", "photo" => "foto1.jpg",
                "author_id" => 1, "author" => "fotografo1", "likes" => "3", "liked" => "1"
            ]
        ]);

        $list = $this->publicationController->listPublications(null, 4);

        $this->assertEquals("storage/uploads/fotografias/foto1.jpg", $list[0]['photo']);
        $this->assertSame(3, $list[0]['likes']);
        $this->assertTrue($list[0]['liked']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_return_an_empty_list_when_there_are_no_publications() {
    
        $this->mockPublicationModel->method('listPublications')->willReturn([]);

        $this->assertSame([], $this->publicationController->listPublications(1, 0));
    }
}
