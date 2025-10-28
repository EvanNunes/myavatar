<?php

namespace App\Command;

use App\Repository\UtilisateurRepository;
use App\Service\Interface\UtilisateurManagerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'remove:user',
    description: 'Supprime un utilisateur à partir de son login',
)]
class RemoveUserCommand extends Command
{
    public function __construct(private EntityManagerInterface $entityManager,
                                private UtilisateurManagerInterface $utilisateurManager,
                                private UtilisateurRepository $utilisateurRepository)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('login', InputArgument::REQUIRED, 'le login de l\'utilisateur à supprimer')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $login = $input->getArgument('login');

        if ($login) {
            $usr = $this->utilisateurRepository->findOneBy(['login' => $login]);

            if ($usr) {
                $this->utilisateurManager->supprimerImage($usr);
                $this->entityManager->remove($usr);
                $this->entityManager->flush();
                $io->success('Utilisateur supprimé.');
                return Command::SUCCESS;
            }
        }

        $io->error('Login invalide.');
        return Command::FAILURE;
    }
}