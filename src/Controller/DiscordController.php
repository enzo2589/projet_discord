<?php

namespace App\Controller;

use App\Entity\Channel;
use App\Entity\Message;
use App\Repository\ChannelRepository;
use App\Repository\MessageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DiscordController extends AbstractController
{
    #[Route('/', name: 'app_discord_home')]
    public function index(Request $request, ChannelRepository $channelRepo, MessageRepository $messageRepo): Response
    {
        $channels = $channelRepo->findAll();
        
        $currentChannelId = $request->query->get('channel_id');
        $currentChannel = null;
        $messages = [];

        if ($currentChannelId) {
            $currentChannel = $channelRepo->find($currentChannelId);
        } elseif (count($channels) > 0) {
            $currentChannel = $channels[0];
        }

        if ($currentChannel) {
            $messages = $messageRepo->findBy(['channel' => $currentChannel], ['createdAt' => 'ASC']);
        }

        return $this->render('discord/index.html.twig', [
            'channels' => $channels,
            'current_channel' => $currentChannel,
            'messages' => $messages,
        ]);
    }

    #[Route('/new-channel', name: 'app_discord_new_channel', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function newChannel(Request $request, EntityManagerInterface $em): Response
    {
        $channelName = trim($request->request->get('channel_name'));
        $channelName = strtolower(str_replace(' ', '-', $channelName));

        if (!empty($channelName)) {
            $channel = new Channel();
            $channel->setName($channelName);
            $em->persist($channel);
            $em->flush();

            return $this->redirectToRoute('app_discord_home', ['channel_id' => $channel->getId()]);
        }

        return $this->redirectToRoute('app_discord_home');
    }

    #[Route('/new-message/{id}', name: 'app_discord_new_message', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function newMessage(Request $request, Channel $channel, EntityManagerInterface $em): Response
    {
        $content = trim($request->request->get('content'));

        if (!empty($content)) {
            $message = new Message();
            $message->setContent($content);
            $message->setCreatedAt(new \DateTime());
            $message->setChannel($channel);
            $message->setAuthor($this->getUser());
            
            $em->persist($message);
            $em->flush();
        }

        return $this->redirectToRoute('app_discord_home', ['channel_id' => $channel->getId()]);
    }
}
