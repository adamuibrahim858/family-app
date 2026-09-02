<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PersonSeeder::class,
            HusbandSeeder::class,
            WifeSeeder::class,
            MarriageSeeder::class,
            ChildrenSeeder::class,
            GallerySeeder::class,
            DocumentarySeeder::class,
            HistorySeeder::class,
            EventSeeder::class,
            EventParticipantSeeder::class,
            NotificationSeeder::class,
            AuditLogSeeder::class,
            ActivityLogSeeder::class,
        ]);
    }
}
