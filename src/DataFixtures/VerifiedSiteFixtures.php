<?php

namespace App\DataFixtures;

use App\Entity\VerifiedSite;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class VerifiedSiteFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);

        $sites = [
            ['LinkedIn', 'https://www.linkedin.com/in/'],
            ['GitHub', 'https://github.com/'],
            ['GitLab', 'https://gitlab.com/'],
            ['YouTube', 'https://www.youtube.com/@'],
            ['Twitch', 'https://www.twitch.tv/'],
            ['Reddit', 'https://www.reddit.com/user/'],
            ['Threads', 'https://www.threads.net/@'],
            ['Stack Overflow', 'https://stackoverflow.com/users/'],
        ];

        foreach ($sites as [$nom, $url]) {
            $site = new VerifiedSite();
            $site->setNom($nom);
            $site->setBaseUrl($url);
            $manager->persist($site);
        }
        $manager->flush();
    }
}
