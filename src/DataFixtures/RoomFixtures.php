<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use App\Entity\Room;
use App\Entity\Location;
use App\Entity\Representation;

class RoomFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            [
                'name'=>'Mars',
                'seats'=>200,
                'location'=>'espace-magh',
                'representation'=>'ayiti-2026-05-28 15:00:00'
            ],
            [
                'name'=>'Jupiter',
                'seats'=>200,
                'location'=>'dexia-art-center',
                'representation'=>'stomp-2026-05-30 20:30:00'
            ],
            [
                'name'=>'Vénus',
                'seats'=>200,
                'location'=>'dexia-art-center',
                'representation'=>'ayiti-2026-05-28 20:30:00'
            ],
            [
                'name'=>'Neptune',
                'seats'=>200,
                'location'=>'la-samaritaine',
                'representation'=>'cible-mouvante-2026-05-30 20:30:00'
            ],
        ];
        
        foreach ($data as $record) {
            $room = new Room();
            $room->setName($record['name']);
            $room->setSeats($record['seats']);
            $room->setLocation($this->getReference($record['location'],Location::class));
            $room->addRepresentation($this->getReference($record['representation'],Representation::class));

            $manager->persist($room);

            $this->addReference($record['name'], $room);
        }

        $manager->flush();
    }

    public function getDependencies():array {
        return [
            LocationFixtures::class,
            RepresentationFixtures::class
        ];
    }
}
