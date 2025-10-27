<?php

namespace App\Command;

use App\Entity\Utilisateur;
use App\Service\Interface\UtilisateurManagerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

#[AsCommand(
    name: 'add:user',
    description: 'Ajoute un utilisateur à la base de données.',
)]
class AddUserCommand extends Command
{
    public function __construct(private EntityManagerInterface $entityManager,
                                private UtilisateurManagerInterface $utilisateurManager,
                                private ParameterBagInterface $parameterBag
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('login', InputArgument::OPTIONAL, 'le login (unique) de l\'utilisateur')
            ->addArgument('password', InputArgument::OPTIONAL, 'le mot de passe de l\'utilisateur')
            ->addArgument('adresseEmail', InputArgument::OPTIONAL, 'l\'adresse mail (unique) de l\'utilisateur')
            ->addArgument('role', InputArgument::OPTIONAL, 'le rôle de l\'utilisateur, (utilisez la syntaxe: ROLE_X)')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $login = $input->getArgument('login');
        $password = $input->getArgument('password');
        $adresseEmail = $input->getArgument('adresseEmail');
        $role = $input->getArgument('role');


        if (!$login || $this->utilisateurManager->loginExists($login)) {
            $question = new Question('Quel login (unique) pour l\'utilisateur ?');
            $question->setValidator(function ($answer) {
                $this->checkIfEmpty($answer);
                if($this->utilisateurManager->loginExists($answer)) {
                    throw new \RuntimeException('Ce login existe déjà !');
                }
                return $answer;
            });
            $login = $io->askQuestion($question);
        }

        if (!$password) {
            $question = new Question('Quel mot de passe pour l\'utilisateur ?');
            $question->setValidator(function ($answer) {
                $this->checkIfEmpty($answer);
                return $answer;
            });
            $password = $io->askQuestion($question);
        }

        if (!$adresseEmail || $this->utilisateurManager->emailExists($adresseEmail)) {
            $question = new Question('Quelle adresse mail (unique) pour l\'utilisateur ?');
            $question->setValidator(function ($answer) {
                $this->checkIfEmpty($answer);
                if($this->utilisateurManager->emailExists($answer)) {
                    throw new \RuntimeException('Ce mail existe déjà !');
                }
                return $answer;
            });
            $adresseEmail = $io->askQuestion($question);
        }

        if (!$role) {
            $role = $io->choice('Quel rôle pour l\'utilisateur ?', $this->parameterBag->get('app_roles'), 'ROLE_USER');
        }

        $usr = new Utilisateur();
        $usr->setLogin($login);
        $usr->setAdresseEmail($adresseEmail);
        $usr->setRoles([$role]);

        $this->utilisateurManager->processNewUtilisateur($usr, $password, null);
        $this->entityManager->persist($usr);
        $this->entityManager->flush();

        $io->success('Utilisateur créé.');
        return Command::SUCCESS;
    }

    private function checkIfEmpty($answer): void {
        if (empty($answer)) {
            throw new \RuntimeException('Ce champs ne peut pas être vide.');
        }
    }
}
