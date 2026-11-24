<?php

use PHPUnit\Framework\TestCase;

use Controller\LikeController;
use Model\Like;
use Model\Publication;

class LikeTest extends TestCase
{
    private $mockLikeModel;
    private $mockPublicationModel;
    private $likeController;

    protected function setUp(): void
    {
        $this->mockLikeModel = $this->createMock(Like::class);
        $this->mockPublicationModel = $this->createMock(Publication::class);

        $this->likeController = new LikeController($this->mockLikeModel, $this->mockPublicationModel);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_like_a_publication()
    {
        $this->mockPublicationModel->method('publicationExists')->willReturn(true);
        $this->mockLikeModel->method('hasLiked')->willReturn(false);
        $this->mockLikeModel->method('countByPublication')->willReturn(4);

        // O usuário ainda não curtiu: deve inserir a curtida
        $this->mockLikeModel->expects($this->once())->method('addLike');
        $this->mockLikeModel->expects($this->never())->method('removeLike');

        $result = $this->likeController->toggleLike(4, 1);

        $this->assertTrue($result['success']);
        $this->assertTrue($result['liked']);
        $this->assertEquals(4, $result['likes']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_remove_the_like_when_the_user_already_liked()
    {
        $this->mockPublicationModel->method('publicationExists')->willReturn(true);
        $this->mockLikeModel->method('hasLiked')->willReturn(true);
        $this->mockLikeModel->method('countByPublication')->willReturn(2);

        // Máximo de uma curtida por usuário: curtir de novo remove a curtida
        $this->mockLikeModel->expects($this->once())->method('removeLike');
        $this->mockLikeModel->expects($this->never())->method('addLike');

        $result = $this->likeController->toggleLike(4, 1);

        $this->assertTrue($result['success']);
        $this->assertFalse($result['liked']);
        $this->assertEquals(2, $result['likes']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_shouldnt_like_a_publication_that_does_not_exist()
    {
        $this->mockPublicationModel->method('publicationExists')->willReturn(false);

        $result = $this->likeController->toggleLike(4, 999);

        $this->assertFalse($result['success']);
        $this->assertEquals("Publicação não encontrada.", $result['message']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_count_the_likes_received_by_a_photographer()
    {
        $this->mockLikeModel->method('countReceived')->willReturn(6);

        $this->assertEquals(6, $this->likeController->countReceived(1));
    }
}
