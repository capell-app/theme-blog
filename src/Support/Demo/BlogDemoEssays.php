<?php

declare(strict_types=1);

namespace Capell\ThemeBlog\Support\Demo;

use Capell\FoundationTheme\Support\Demo\SelfHostedDemoMedia;
use Capell\ThemeBlog\Support\PageStory;

/**
 * The six pieces of the invented issue 14, each with its full text. Every person and place in them is made up.
 *
 * @phpstan-type Essay array{surface: string, slug: string, kind: string, title: string, author: string, summary: string, topic: string, date: string, picture: string, pictureAlt: string, caption: string, parts: array<string, string>, text: string}
 */
final class BlogDemoEssays
{
    /** @var array<string, string> */
    public const array WRITERS = [
        'Imogen Rask' => 'Librarian and essayist. Writes about reading rooms and the people who keep them open.',
        'Kofi Adeyemi' => 'Reporter. Visits one workshop for each issue and stays for a week.',
        'Tobias Ferreira' => 'Joiner. Has taught eleven apprentices and written about most of them.',
        'Hana Whitlow' => 'Book conservator. Repairs account books, parish registers and the odd atlas.',
        'Daniel Okoro' => 'Reporter. Covers markets, repair shops and what people carry into them.',
    ];

    /** @return list<Essay> */
    public static function all(): array
    {
        return [
            self::libraryTable(),
            self::glazeTests(),
            self::dullTool(),
            self::ledger(),
            self::kettle(),
            self::letters(),
        ];
    }

    /** @param  Essay  $essay */
    public static function html(array $essay): string
    {
        return trim($essay['text']);
    }

    /**
     * One piece as a list shows it.
     *
     * @param  Essay  $essay
     * @return array<string, mixed>
     */
    public static function item(array $essay, bool $summary = true, bool $picture = false): array
    {
        return [
            'title' => $essay['title'],
            'url' => '/' . $essay['slug'],
            ...($essay['author'] === 'Readers' ? ['byline' => 'From readers'] : ['author' => $essay['author']]),
            'publishedAt' => $essay['date'],
            'readingMinutes' => PageStory::minutesFor(self::html($essay)),
            ...($summary ? ['summary' => $essay['summary']] : []),
            ...($picture ? ['image' => self::picture($essay['picture']), 'imageAlt' => $essay['pictureAlt']] : []),
        ];
    }

    public static function picture(string $group): ?string
    {
        return SelfHostedDemoMedia::poolUrl('journal', $group, 1);
    }

    private static function figure(string $group, string $alt, string $caption): string
    {
        return sprintf(
            '<figure><img src="%s" alt="%s" width="1600" height="900"><figcaption>%s</figcaption></figure>',
            e((string) self::picture($group)),
            e($alt),
            e($caption),
        );
    }

    /** @return Essay */
    private static function libraryTable(): array
    {
        $figure = self::figure('desk', 'A person writing on loose papers at a wooden table beside a mug', 'Papers hold a seat for about twenty minutes. After that, by custom, it is anybody\'s.');

        return [
            'surface' => 'detail',
            'slug' => 'theme-blog-detail',
            'kind' => 'Essay',
            'title' => 'What a library table is for',
            'author' => 'Imogen Rask',
            'summary' => 'Long tables were built so that strangers could work side by side without speaking. A year spent at one, and what the arrangement still does that a desk at home cannot.',
            'topic' => 'Libraries',
            'date' => '2026-11-02',
            'picture' => 'library',
            'pictureAlt' => 'A long library reading room with rows of tables under an iron and glass roof',
            'caption' => 'The reading room on a weekday morning, before most of the members arrive.',
            'parts' => ['a-seat-with-no-owner' => 'A seat with no owner', 'rules-nobody-wrote-down' => 'Rules nobody wrote down', 'what-the-desk-at-home-lacks' => 'What the desk at home lacks'],
            'text' => <<<HTML
                <p>The table is fourteen feet long and seats ten, five to a side, with a green lamp for every two chairs. I took the third seat from the window on the first Monday of last November and, apart from a fortnight in August, I have sat in it or near it four mornings a week since. Nobody assigned it to me. Nobody could have: the library has no system for assigning seats, and the members would not stand for one.</p>
                <p>I had come to finish a book. I stayed, long after the book was done, because the table turned out to be doing something for me that I could not at first name, and that I have spent a good part of this year trying to describe.</p>
                <h2 id="a-seat-with-no-owner">A seat with no owner</h2>
                <p>A long table makes one promise and keeps it: you may sit here, and so may anyone else. The chair is yours only while you are in it. When you get up for the catalogue or the kettle, your papers hold the place for perhaps twenty minutes, and after that the place is open again.</p>
                <p>This sounds like a small thing. It changes how you work. At a desk of your own you can leave a job half done and tell yourself you will pick it up tomorrow, because tomorrow the desk will still be yours. At the long table there is no tomorrow to lean on. You do the morning's work in the morning.</p>
                {$figure}
                <h2 id="rules-nobody-wrote-down">Rules nobody wrote down</h2>
                <p>There is one printed rule in the room, on a card by the door, and it concerns ink. Everything else is custom. You do not speak at the table, though you may at the window. You do not read over a shoulder. You do not ask what someone is working on until they have told you, which can take months.</p>
                <blockquote><p>Nine people who never speak to you can still make it very hard to waste a morning.</p></blockquote>
                <p>What the customs add up to is a kind of company without conversation. The man opposite me is cataloguing a collection of railway timetables. I know this because of the timetables, not because he said so. In a year we have exchanged perhaps forty words, most of them about the radiator. I would notice within a day if he stopped coming, and I think he would notice the same of me.</p>
                <h2 id="what-the-desk-at-home-lacks">What the desk at home lacks</h2>
                <p>I have a good desk at home. It has a better chair than the library's and a door that shuts. What it does not have is anyone else getting on with their work in plain sight, and that turns out to be most of what I needed. The table does not help me think. It helps me stay.</p>
                <p>Libraries are usually defended for their books, and the books matter. But the room I sit in could lose half its shelves and still do this second job, which is to give strangers a place to be industrious together. The table was built for that. It still works.</p>
                HTML,
        ];
    }

    /** @return Essay */
    private static function glazeTests(): array
    {
        $figure = self::figure('wheel', 'Two hands shaping a bowl on a potter\'s wheel, seen from above', 'Each test starts as a thumb-sized piece cut from the same clay as the pots.');

        return [
            'surface' => 'glaze-tests',
            'slug' => 'theme-blog-glaze-tests',
            'kind' => 'Report',
            'title' => 'Glaze tests nobody keeps',
            'author' => 'Kofi Adeyemi',
            'summary' => 'A potter fires hundreds of small tiles to find one colour, then throws the rest away. One studio labelled and shelved every tile for ten years.',
            'topic' => 'Materials',
            'date' => '2026-11-09',
            'picture' => 'glaze',
            'pictureAlt' => 'Rows of glazed ceramic bottles in pale greens and greys',
            'caption' => 'The green on these bottles took two hundred and six tests to reach.',
            'parts' => ['two-hundred-and-six-greens' => 'Two hundred and six greens', 'the-shelf-as-a-notebook' => 'The shelf as a notebook', 'what-a-failure-is-worth' => 'What a failure is worth'],
            'text' => <<<HTML
                <p>The tiles hang on nails, forty to a board, and there are nineteen boards. Each tile is the size of a thumb and has a number scratched into its back before the first firing. Marta Lindqvist started the boards because she was tired of making the same mistake twice, and for the first two years she was the only person in the studio who thought they were worth the wall.</p>
                <p>Most potters test and most potters throw the tests away. A tile is cheap, the kiln is already hot, and once you have the colour you wanted there seems to be no reason to keep the thirty you did not.</p>
                <h2 id="two-hundred-and-six-greens">Two hundred and six greens</h2>
                <p>The green the studio is known for is number 206. Tiles 1 to 60 are brown. From 61 to 140 they are nearly right and wrong in ways that matter: too glossy, too thin at the rim, lovely on the tile and grey on anything larger than a cup. Lindqvist can take you along the row and say what changed at each step, a little less iron, a slower cooling, a different supplier of ash.</p>
                {$figure}
                <p>None of that would be possible from her notebooks alone, she says. The notebooks record what she did. Only the tiles record what happened.</p>
                <h2 id="the-shelf-as-a-notebook">The shelf as a notebook</h2>
                <p>In the week I spent there I watched four people use the boards. An apprentice held a cracked bowl against tile 88 and found the same crack. A customer who wanted a blue the studio does not make was shown eleven blues it had once made by accident, and ordered the seventh.</p>
                <blockquote><p>The notebooks record what she did. Only the tiles record what happened.</p></blockquote>
                <h2 id="what-a-failure-is-worth">What a failure is worth</h2>
                <p>Not everybody is persuaded. Lindqvist's business partner still calls the boards the graveyard, and points out that they take up the best-lit wall in the building. But last spring their ash supplier closed, and the green went brown overnight. They walked along the row to tile 47, read the number on the back, and knew by lunchtime what the new ash was missing.</p>
                <p>There are now twenty boards. The new one has six tiles on it, all of them brown.</p>
                HTML,
        ];
    }

    /** @return Essay */
    private static function dullTool(): array
    {
        return [
            'surface' => 'dull-tool',
            'slug' => 'theme-blog-dull-tool',
            'kind' => 'Essay',
            'title' => 'The case for the dull tool',
            'author' => 'Tobias Ferreira',
            'summary' => 'A joiner argues that a chisel kept a little short of sharp teaches better habits than one that forgives everything, and explains why his apprentices spend their first month with the worst set in the shop.',
            'topic' => 'Tools',
            'date' => '2026-11-16',
            'picture' => 'tools',
            'pictureAlt' => 'A hammer, a punch, thread and offcuts of leather on a wooden table',
            'caption' => 'The first-month set. Nothing on this bench will flatter you.',
            'parts' => ['the-worst-set-in-the-shop' => 'The worst set in the shop', 'what-sharpness-hides' => 'What sharpness hides', 'the-second-month' => 'The second month'],
            'text' => <<<'HTML'
                <p>Every apprentice I have taught has asked me the same question by the end of the first week, and all of them have asked it politely. They want to know when they will be given a proper chisel. I tell them the truth, which is that the one in their hand is a proper chisel, and that it was sharp when I bought it in 1998.</p>
                <p>I am not against sharpening. I own four stones and a leather strop that I am fonder of than I should be. My case is narrower than that. I think a person should meet the wood before they meet the edge.</p>
                <h2 id="the-worst-set-in-the-shop">The worst set in the shop</h2>
                <p>There are six chisels in the first-month set. They are not blunt, and none of them is dangerous. They are what I would call short of sharp: they will cut along the grain if you hold them well and will refuse if you do not. They refuse quite often in the first week.</p>
                <p>What the apprentice learns from the refusal is where their weight is. A dull chisel will not go where your arm sends it. It goes where your feet, hip and shoulder have agreed it should go, and until they agree it goes nowhere.</p>
                <h2 id="what-sharpness-hides">What sharpness hides</h2>
                <p>Give the same person a fresh edge on the first morning and they will cut a decent joint by the afternoon. They will be pleased, and so will I. Then in the third week the edge goes off, as edges do, and the joints go with it, and neither of us can tell what they have been doing wrong because it was never visible before.</p>
                <blockquote><p>A sharp chisel hides your mistakes for you. A dull one hands them back, one at a time, until you stop making them.</p></blockquote>
                <p>I have heard the objection that this is hazing with a philosophy attached. It would be, if I left them alone with it. I stand at the next bench for the whole month and I use the same set.</p>
                <h2 id="the-second-month">The second month</h2>
                <p>On the first day of the second month we spend the morning at the stones. I show them once, and then they sharpen all six of the chisels they have been cursing. By then they know what they are asking the edge to do, so they know when they have reached it. Most of them get there before lunch.</p>
                <p>Then I take the six chisels, now very good chisels, and put them to work on the shop floor until they are short of sharp again. The next apprentice starts in September.</p>
                HTML,
        ];
    }

    /** @return Essay */
    private static function ledger(): array
    {
        return [
            'surface' => 'ledger',
            'slug' => 'theme-blog-ledger',
            'kind' => 'Essay',
            'title' => 'Mending a ledger nobody reads',
            'author' => 'Hana Whitlow',
            'summary' => 'Eleven weeks of work on the account book of a rope works that closed in 1911, and why it was worth doing properly.',
            'topic' => 'Repair',
            'date' => '2026-11-23',
            'picture' => 'ledger',
            'pictureAlt' => 'A stack of old leather-bound books on a wooden desk',
            'caption' => 'The rope works ledger is second from the bottom.',
            'parts' => ['what-came-in-the-box' => 'What came in the box', 'eleven-weeks' => 'Eleven weeks', 'who-it-is-for' => 'Who it is for'],
            'text' => <<<'HTML'
                <p>The archive's own form asks how often an item is consulted, and there are three boxes to choose from. Whoever filled in the form for the rope works ledger had ticked none of them and written underneath, in pencil, not since we have had it.</p>
                <p>They had had it since 1954. It came to my bench because a shelf collapsed, and because the insurance would pay to put right what the shelf had done.</p>
                <h2 id="what-came-in-the-box">What came in the box</h2>
                <p>Four hundred and twelve pages, a spine in three pieces, and a front board that had been mended once already with parcel tape. The writing inside is one person's for the first thirty years and then, from a Tuesday in 1889, somebody else's. It lists hemp bought, rope sold and wages paid. It mentions the weather only when the weather cost money.</p>
                <h2 id="eleven-weeks">Eleven weeks</h2>
                <p>Lifting the tape took nine days. I resewed the sections on new cords, which seemed only right, and kept the old ones in an envelope at the back. Where the leather had gone I pieced in new leather and coloured it a shade too light, so that anybody who looks will be able to see which part is mine.</p>
                <p>That last habit surprises people. They expect a good repair to vanish. In my trade a repair that vanishes is a small lie, and the next person to open the book deserves to know what they are holding.</p>
                <blockquote><p>In my trade a repair that vanishes is a small lie.</p></blockquote>
                <h2 id="who-it-is-for">Who it is for</h2>
                <p>I am asked, usually kindly, whether it was worth eleven weeks. I do not know who will want it. I know that the second clerk began in March 1889 with a hand so careful it is almost drawn, and that by June they were writing as fast as the first one had. I know that somebody called J. Marsh was paid for a full week in which they did not work, and that the reason given is one word, daughter.</p>
                <p>Nobody has read that line in seventy years, as far as the archive can tell. It can be read now. The book opens flat, the pages turn, and it will go on doing both for a good while after I have stopped.</p>
                HTML,
        ];
    }

    /** @return Essay */
    private static function kettle(): array
    {
        return [
            'surface' => 'kettle',
            'slug' => 'theme-blog-kettle',
            'kind' => 'Report',
            'title' => 'Who repairs the repair café\'s kettle',
            'author' => 'Daniel Okoro',
            'summary' => 'Eight volunteers, one hall and a queue of toasters. What happens when the thing that breaks is their own.',
            'topic' => 'Repair',
            'date' => '2026-11-30',
            'picture' => 'repair',
            'pictureAlt' => 'A person working at a bench covered with hand tools and small parts',
            'caption' => 'The small-parts table, which is always the busiest.',
            'parts' => ['saturday-ten-o-clock' => 'Saturday, ten o\'clock', 'the-rule-about-watching' => 'The rule about watching', 'the-kettle' => 'The kettle'],
            'text' => <<<'HTML'
                <p>The kettle went at twenty to eleven, with thirty people in the hall. There was a click and then no light. It is a large steel urn of the sort that scout groups own, and for six years it had made every cup of tea served at the repair café on the first Saturday of the month.</p>
                <p>Eight people who can mend a kettle looked at it. Then they looked at the queue, and went back to other people's toasters.</p>
                <h2 id="saturday-ten-o-clock">Saturday, ten o'clock</h2>
                <p>The café opens at ten and the queue starts at half past nine. People bring lamps, radios, a great many vacuum cleaners and, on the morning I was there, a mechanical owl. A volunteer at the door writes down what the thing is and what it has stopped doing. About two in three leave working. The rest leave with a clear account of why not, which some visitors tell me they value almost as much.</p>
                <h2 id="the-rule-about-watching">The rule about watching</h2>
                <p>There is only one rule, and it is that you stay with your object. You do not drop it off. You sit across the table while it is opened, hold the torch, and are handed the screws. Rukhsana, who runs the electrical table, says the point was never the lamps.</p>
                <blockquote><p>If I mend it while you are out shopping, you have a lamp. If you watch, you have a lamp and you know what is inside it.</p></blockquote>
                <h2 id="the-kettle">The kettle</h2>
                <p>By noon the hall was cold and there had been no tea for an hour and a half. The owl was working. A boy of about ten, who had come with a radio and stayed after it was fixed, asked why nobody was mending the urn.</p>
                <p>Nobody had a good answer, so he was given the torch. Rukhsana took off the base and he held the screws. The fault was a cut-out switch that had done exactly what it was meant to do when somebody let the urn boil dry. She showed him the button. He pressed it.</p>
                <p>It is written in the book like everything else. Item, one kettle. Fault, reset. Owner, us.</p>
                HTML,
        ];
    }

    /** @return Essay */
    private static function letters(): array
    {
        return [
            'surface' => 'letters',
            'slug' => 'theme-blog-letters',
            'kind' => 'Letters',
            'title' => 'On sharpening, and on not sharpening',
            'author' => 'Readers',
            'summary' => 'Four readers answer Tobias Ferreira, and one of them sends a chisel.',
            'topic' => 'Tools',
            'date' => '2026-12-07',
            'picture' => 'letters',
            'pictureAlt' => 'A fountain pen writing a line in ink on paper',
            'caption' => 'We print letters as they arrive, shortened only for space.',
            'parts' => ['from-a-carver' => 'From a carver in Hexham', 'from-a-surgeon' => 'From a retired surgeon', 'from-a-former-apprentice' => 'From a former apprentice'],
            'text' => <<<'HTML'
                <p>Tobias Ferreira's essay on dull chisels brought more post than anything we have printed since the piece on darning. We have room for three letters. The fourth came with a parcel, which we have passed on.</p>
                <h2 id="from-a-carver">From a carver in Hexham</h2>
                <p>I read the piece twice and disagreed with it twice. A dull tool slips, and a tool that slips goes into the hand that is holding the work. I have the scar and I was taught by a man with the same scar. If a student leans badly, tell them so. You have a mouth, and it is quicker than a month.</p>
                <p>I will allow him this much. I have never once seen a beginner sharpen a thing properly before they knew what it was for.</p>
                <h2 id="from-a-surgeon">From a retired surgeon</h2>
                <p>We were taught on fruit, and nobody pretended that the fruit was a patient. What struck me in the essay was the teacher standing at the next bench using the same bad tools. That is the part that costs something, and I suspect it is the part that works.</p>
                <h2 id="from-a-former-apprentice">From a former apprentice</h2>
                <p>I was number seven. I hated that set, and I would like it recorded that the third chisel from the left has a loose handle and has had one since at least 2011.</p>
                <blockquote><p>I now teach two apprentices of my own. I bought them the best chisels I could afford, and in the second week I quietly swapped them.</p></blockquote>
                <p>Letters for the next issue should reach us by 15 January. Write about anything in this one, sharp or otherwise.</p>
                HTML,
        ];
    }
}
