<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Fills the library with real, well-known books.
 *
 * Publisher and year are those of the first edition (or of the first
 * English edition for translated works). ISBNs are left empty because
 * they differ for every edition and printing. The ISBNs stored here are
 * generated sample values (valid format, valid check digit), not real ones.
 *
 * Safe to run more than once: categories, authors and books that already
 * exist (matched by name / title) are reused, never duplicated.
 */
class BookCatalogueSeeder extends Seeder
{
    /** @var array<string, string> category name => description */
    public const CATEGORIES = [
        'Fiction & Literature' => 'Classic and modern novels from around the world.',
        'Science Fiction & Fantasy' => 'Imagined worlds, future societies and epic quests.',
        'Philippine Literature' => 'Novels and poetry by Filipino writers.',
        'Science' => 'Popular and foundational works in the natural sciences.',
        'History' => 'Accounts of past events, nations and civilisations.',
        'Philosophy' => 'Works on ethics, knowledge, politics and the meaning of life.',
        'Computer Science' => 'Programming, software engineering and computing theory.',
        'Business & Economics' => 'Economics, investing, management and entrepreneurship.',
        'Psychology & Self-Help' => 'The mind, behaviour, habits and personal growth.',
        'Biography & Memoir' => 'Life stories told by or about remarkable people.',
        "Children's & Young Adult" => 'Picture books, middle-grade and young adult fiction.',
    ];

    /** @var list<array{0: string, 1: list<string>, 2: string, 3: ?string, 4: int}> title, authors, category, publisher, year */
    public const BOOKS = [
        // Fiction & Literature
        ['To Kill a Mockingbird', ['Harper Lee'], 'Fiction & Literature', 'J. B. Lippincott & Co.', 1960],
        ['Nineteen Eighty-Four', ['George Orwell'], 'Fiction & Literature', 'Secker & Warburg', 1949],
        ['Animal Farm', ['George Orwell'], 'Fiction & Literature', 'Secker & Warburg', 1945],
        ['Pride and Prejudice', ['Jane Austen'], 'Fiction & Literature', 'T. Egerton', 1813],
        ['The Great Gatsby', ['F. Scott Fitzgerald'], 'Fiction & Literature', "Charles Scribner's Sons", 1925],
        ['Moby-Dick', ['Herman Melville'], 'Fiction & Literature', 'Harper & Brothers', 1851],
        ['Jane Eyre', ['Charlotte Brontë'], 'Fiction & Literature', 'Smith, Elder & Co.', 1847],
        ['Wuthering Heights', ['Emily Brontë'], 'Fiction & Literature', 'Thomas Cautley Newby', 1847],
        ['Frankenstein', ['Mary Shelley'], 'Fiction & Literature', 'Lackington, Hughes, Harding, Mavor & Jones', 1818],
        ['The Catcher in the Rye', ['J. D. Salinger'], 'Fiction & Literature', 'Little, Brown and Company', 1951],
        ['Brave New World', ['Aldous Huxley'], 'Fiction & Literature', 'Chatto & Windus', 1932],
        ['Fahrenheit 451', ['Ray Bradbury'], 'Fiction & Literature', 'Ballantine Books', 1953],
        ['Of Mice and Men', ['John Steinbeck'], 'Fiction & Literature', 'Covici-Friede', 1937],
        ['The Grapes of Wrath', ['John Steinbeck'], 'Fiction & Literature', 'The Viking Press', 1939],
        ['One Hundred Years of Solitude', ['Gabriel García Márquez'], 'Fiction & Literature', 'Editorial Sudamericana', 1967],
        ['Things Fall Apart', ['Chinua Achebe'], 'Fiction & Literature', 'William Heinemann Ltd', 1958],
        ['The Old Man and the Sea', ['Ernest Hemingway'], 'Fiction & Literature', "Charles Scribner's Sons", 1952],
        ['Crime and Punishment', ['Fyodor Dostoevsky'], 'Fiction & Literature', 'The Russian Messenger', 1866],
        ['War and Peace', ['Leo Tolstoy'], 'Fiction & Literature', 'The Russian Messenger', 1869],
        ['Great Expectations', ['Charles Dickens'], 'Fiction & Literature', 'Chapman & Hall', 1861],
        ['The Little Prince', ['Antoine de Saint-Exupéry'], 'Fiction & Literature', 'Reynal & Hitchcock', 1943],
        ['The Alchemist', ['Paulo Coelho'], 'Fiction & Literature', 'Editora Rocco', 1988],
        ['Beloved', ['Toni Morrison'], 'Fiction & Literature', 'Alfred A. Knopf', 1987],
        ['The Kite Runner', ['Khaled Hosseini'], 'Fiction & Literature', 'Riverhead Books', 2003],
        ['Lord of the Flies', ['William Golding'], 'Fiction & Literature', 'Faber and Faber', 1954],
        ['The Picture of Dorian Gray', ['Oscar Wilde'], 'Fiction & Literature', 'Ward, Lock & Co.', 1891],

        // Science Fiction & Fantasy
        ['The Hobbit', ['J. R. R. Tolkien'], 'Science Fiction & Fantasy', 'George Allen & Unwin', 1937],
        ['The Fellowship of the Ring', ['J. R. R. Tolkien'], 'Science Fiction & Fantasy', 'George Allen & Unwin', 1954],
        ['Dune', ['Frank Herbert'], 'Science Fiction & Fantasy', 'Chilton Books', 1965],
        ['Foundation', ['Isaac Asimov'], 'Science Fiction & Fantasy', 'Gnome Press', 1951],
        ['The Left Hand of Darkness', ['Ursula K. Le Guin'], 'Science Fiction & Fantasy', 'Ace Books', 1969],
        ['A Wizard of Earthsea', ['Ursula K. Le Guin'], 'Science Fiction & Fantasy', 'Parnassus Press', 1968],
        ['Neuromancer', ['William Gibson'], 'Science Fiction & Fantasy', 'Ace Books', 1984],
        ["The Hitchhiker's Guide to the Galaxy", ['Douglas Adams'], 'Science Fiction & Fantasy', 'Pan Books', 1979],
        ["Ender's Game", ['Orson Scott Card'], 'Science Fiction & Fantasy', 'Tor Books', 1985],
        ['The Martian', ['Andy Weir'], 'Science Fiction & Fantasy', 'Crown Publishing', 2014],

        // Philippine Literature
        ['Noli Me Tángere', ['José Rizal'], 'Philippine Literature', 'Berliner Buchdruckerei-Actiengesellschaft', 1887],
        ['El Filibusterismo', ['José Rizal'], 'Philippine Literature', 'F. Meyer-van Loo Press', 1891],
        ['Florante at Laura', ['Francisco Balagtas'], 'Philippine Literature', null, 1838],
        ['Po-on', ['F. Sionil José'], 'Philippine Literature', 'Solidaridad Publishing House', 1984],
        ['Ilustrado', ['Miguel Syjuco'], 'Philippine Literature', 'Farrar, Straus and Giroux', 2010],
        ['America Is in the Heart', ['Carlos Bulosan'], 'Philippine Literature', 'Harcourt, Brace and Company', 1946],
        ['Smaller and Smaller Circles', ['F. H. Batacan'], 'Philippine Literature', 'University of the Philippines Press', 2002],
        ['Without Seeing the Dawn', ['Stevan Javellana'], 'Philippine Literature', 'Little, Brown and Company', 1947],

        // Science
        ['A Brief History of Time', ['Stephen Hawking'], 'Science', 'Bantam Books', 1988],
        ['The Selfish Gene', ['Richard Dawkins'], 'Science', 'Oxford University Press', 1976],
        ['Cosmos', ['Carl Sagan'], 'Science', 'Random House', 1980],
        ['On the Origin of Species', ['Charles Darwin'], 'Science', 'John Murray', 1859],
        ['The Double Helix', ['James D. Watson'], 'Science', 'Atheneum', 1968],
        ['Silent Spring', ['Rachel Carson'], 'Science', 'Houghton Mifflin', 1962],
        ['The Structure of Scientific Revolutions', ['Thomas S. Kuhn'], 'Science', 'University of Chicago Press', 1962],
        ['The Gene: An Intimate History', ['Siddhartha Mukherjee'], 'Science', 'Scribner', 2016],
        ['The Emperor of All Maladies', ['Siddhartha Mukherjee'], 'Science', 'Scribner', 2010],
        ['The Immortal Life of Henrietta Lacks', ['Rebecca Skloot'], 'Science', 'Crown Publishing', 2010],
        ['The Elegant Universe', ['Brian Greene'], 'Science', 'W. W. Norton & Company', 1999],
        ["Surely You're Joking, Mr. Feynman!", ['Richard P. Feynman', 'Ralph Leighton'], 'Science', 'W. W. Norton & Company', 1985],
        ['Astrophysics for People in a Hurry', ['Neil deGrasse Tyson'], 'Science', 'W. W. Norton & Company', 2017],

        // History
        ['Sapiens: A Brief History of Humankind', ['Yuval Noah Harari'], 'History', 'Harvill Secker', 2014],
        ['Guns, Germs, and Steel', ['Jared Diamond'], 'History', 'W. W. Norton & Company', 1997],
        ['The Rise and Fall of the Third Reich', ['William L. Shirer'], 'History', 'Simon & Schuster', 1960],
        ['SPQR: A History of Ancient Rome', ['Mary Beard'], 'History', 'Profile Books', 2015],
        ['The Guns of August', ['Barbara W. Tuchman'], 'History', 'Macmillan', 1962],
        ["A People's History of the United States", ['Howard Zinn'], 'History', 'Harper & Row', 1980],
        ['The Silk Roads: A New History of the World', ['Peter Frankopan'], 'History', 'Bloomsbury', 2015],
        ['Postwar: A History of Europe Since 1945', ['Tony Judt'], 'History', 'Penguin Press', 2005],
        ['The Wright Brothers', ['David McCullough'], 'History', 'Simon & Schuster', 2015],

        // Philosophy
        ['Meditations', ['Marcus Aurelius'], 'Philosophy', 'Modern Library', 2002],
        ['The Republic', ['Plato'], 'Philosophy', 'Penguin Classics', 1955],
        ['The Prince', ['Niccolò Machiavelli'], 'Philosophy', "Antonio Blado d'Asola", 1532],
        ['Critique of Pure Reason', ['Immanuel Kant'], 'Philosophy', 'Johann Friedrich Hartknoch', 1781],
        ['Thus Spoke Zarathustra', ['Friedrich Nietzsche'], 'Philosophy', 'Ernst Schmeitzner', 1883],
        ['Beyond Good and Evil', ['Friedrich Nietzsche'], 'Philosophy', 'C. G. Naumann', 1886],
        ['The Myth of Sisyphus', ['Albert Camus'], 'Philosophy', 'Gallimard', 1942],
        ["Sophie's World", ['Jostein Gaarder'], 'Philosophy', 'Aschehoug', 1991],

        // Computer Science
        ['The C Programming Language', ['Brian W. Kernighan', 'Dennis M. Ritchie'], 'Computer Science', 'Prentice Hall', 1978],
        ['Clean Code', ['Robert C. Martin'], 'Computer Science', 'Prentice Hall', 2008],
        ['The Pragmatic Programmer', ['Andrew Hunt', 'David Thomas'], 'Computer Science', 'Addison-Wesley', 1999],
        ['Design Patterns: Elements of Reusable Object-Oriented Software', ['Erich Gamma', 'Richard Helm', 'Ralph Johnson', 'John Vlissides'], 'Computer Science', 'Addison-Wesley', 1994],
        ['Introduction to Algorithms', ['Thomas H. Cormen', 'Charles E. Leiserson', 'Ronald L. Rivest'], 'Computer Science', 'MIT Press', 1990],
        ['Structure and Interpretation of Computer Programs', ['Harold Abelson', 'Gerald Jay Sussman', 'Julie Sussman'], 'Computer Science', 'MIT Press', 1985],
        ['The Mythical Man-Month', ['Frederick P. Brooks Jr.'], 'Computer Science', 'Addison-Wesley', 1975],
        ['The Art of Computer Programming, Volume 1', ['Donald E. Knuth'], 'Computer Science', 'Addison-Wesley', 1968],
        ['Code: The Hidden Language of Computer Hardware and Software', ['Charles Petzold'], 'Computer Science', 'Microsoft Press', 1999],
        ['Refactoring: Improving the Design of Existing Code', ['Martin Fowler'], 'Computer Science', 'Addison-Wesley', 1999],
        ['Artificial Intelligence: A Modern Approach', ['Stuart Russell', 'Peter Norvig'], 'Computer Science', 'Prentice Hall', 1995],
        ['Database System Concepts', ['Henry F. Korth', 'Abraham Silberschatz'], 'Computer Science', 'McGraw-Hill', 1986],
        ['Head First Design Patterns', ['Eric Freeman', 'Elisabeth Robson', 'Kathy Sierra', 'Bert Bates'], 'Computer Science', "O'Reilly Media", 2004],
        ['Eloquent JavaScript', ['Marijn Haverbeke'], 'Computer Science', 'No Starch Press', 2011],

        // Business & Economics
        ['The Wealth of Nations', ['Adam Smith'], 'Business & Economics', 'W. Strahan and T. Cadell', 1776],
        ['The Intelligent Investor', ['Benjamin Graham'], 'Business & Economics', 'Harper & Brothers', 1949],
        ['Freakonomics', ['Steven D. Levitt', 'Stephen J. Dubner'], 'Business & Economics', 'William Morrow', 2005],
        ['Good to Great', ['Jim Collins'], 'Business & Economics', 'HarperBusiness', 2001],
        ['The Lean Startup', ['Eric Ries'], 'Business & Economics', 'Crown Business', 2011],
        ['Zero to One', ['Peter Thiel', 'Blake Masters'], 'Business & Economics', 'Crown Business', 2014],
        ['Capital in the Twenty-First Century', ['Thomas Piketty'], 'Business & Economics', 'Belknap Press', 2014],
        ["The Innovator's Dilemma", ['Clayton M. Christensen'], 'Business & Economics', 'Harvard Business School Press', 1997],

        // Psychology & Self-Help
        ['Thinking, Fast and Slow', ['Daniel Kahneman'], 'Psychology & Self-Help', 'Farrar, Straus and Giroux', 2011],
        ["Man's Search for Meaning", ['Viktor E. Frankl'], 'Psychology & Self-Help', 'Beacon Press', 1959],
        ['How to Win Friends and Influence People', ['Dale Carnegie'], 'Psychology & Self-Help', 'Simon & Schuster', 1936],
        ['The 7 Habits of Highly Effective People', ['Stephen R. Covey'], 'Psychology & Self-Help', 'Free Press', 1989],
        ['Atomic Habits', ['James Clear'], 'Psychology & Self-Help', 'Avery', 2018],
        ['Mindset: The New Psychology of Success', ['Carol S. Dweck'], 'Psychology & Self-Help', 'Random House', 2006],
        ["Quiet: The Power of Introverts in a World That Can't Stop Talking", ['Susan Cain'], 'Psychology & Self-Help', 'Crown Publishing', 2012],
        ['Grit: The Power of Passion and Perseverance', ['Angela Duckworth'], 'Psychology & Self-Help', 'Scribner', 2016],
        ['Deep Work', ['Cal Newport'], 'Psychology & Self-Help', 'Grand Central Publishing', 2016],

        // Biography & Memoir
        ['The Diary of a Young Girl', ['Anne Frank'], 'Biography & Memoir', 'Contact Publishing', 1947],
        ['Long Walk to Freedom', ['Nelson Mandela'], 'Biography & Memoir', 'Little, Brown and Company', 1994],
        ['Steve Jobs', ['Walter Isaacson'], 'Biography & Memoir', 'Simon & Schuster', 2011],
        ['I Am Malala', ['Malala Yousafzai', 'Christina Lamb'], 'Biography & Memoir', 'Little, Brown and Company', 2013],
        ['Educated', ['Tara Westover'], 'Biography & Memoir', 'Random House', 2018],
        ['Becoming', ['Michelle Obama'], 'Biography & Memoir', 'Crown Publishing', 2018],
        ['The Autobiography of Malcolm X', ['Malcolm X', 'Alex Haley'], 'Biography & Memoir', 'Grove Press', 1965],
        ['Night', ['Elie Wiesel'], 'Biography & Memoir', 'Hill & Wang', 1960],

        // Children's & Young Adult
        ["Charlotte's Web", ['E. B. White'], "Children's & Young Adult", 'Harper & Brothers', 1952],
        ["Harry Potter and the Philosopher's Stone", ['J. K. Rowling'], "Children's & Young Adult", 'Bloomsbury', 1997],
        ['Matilda', ['Roald Dahl'], "Children's & Young Adult", 'Jonathan Cape', 1988],
        ['The Lion, the Witch and the Wardrobe', ['C. S. Lewis'], "Children's & Young Adult", 'Geoffrey Bles', 1950],
        ['Where the Wild Things Are', ['Maurice Sendak'], "Children's & Young Adult", 'Harper & Row', 1963],
        ["Alice's Adventures in Wonderland", ['Lewis Carroll'], "Children's & Young Adult", 'Macmillan', 1865],
        ['The Hunger Games', ['Suzanne Collins'], "Children's & Young Adult", 'Scholastic Press', 2008],
        ['The Giver', ['Lois Lowry'], "Children's & Young Adult", 'Houghton Mifflin', 1993],
        ['Wonder', ['R. J. Palacio'], "Children's & Young Adult", 'Alfred A. Knopf', 2012],
        ['Holes', ['Louis Sachar'], "Children's & Young Adult", 'Farrar, Straus and Giroux', 1998],
    ];

    /** Copies owned per title, cycled so the shelves look realistic. */
    private const COPIES = [3, 2, 4, 1, 5, 2, 3];

    /**
     * A sample ISBN-13 for the book at position $index in BOOKS.
     *
     * Unique per position and has a correct check digit, but it is NOT the
     * book's real ISBN: these numbers are for demo data only.
     */
    public static function sampleIsbn(int $index): string
    {
        $body = '9789'.str_pad((string) ($index + 1), 8, '0', STR_PAD_LEFT);

        $sum = 0;
        foreach (str_split($body) as $position => $digit) {
            $sum += (int) $digit * ($position % 2 === 0 ? 1 : 3);
        }

        return $body.((10 - $sum % 10) % 10);
    }

    public function run(): void
    {
        DB::transaction(function () {
            $categories = [];
            foreach (self::CATEGORIES as $name => $description) {
                $categories[$name] = Category::firstOrCreate(['name' => $name], ['description' => $description]);
            }

            foreach (self::BOOKS as $i => [$title, $authorNames, $category, $publisher, $year]) {
                $copies = self::COPIES[$i % count(self::COPIES)];

                $book = Book::firstOrCreate(['title' => $title], [
                    'category_id' => $categories[$category]->id,
                    'publisher' => $publisher,
                    'year_published' => $year,
                    'total_copies' => $copies,
                    'available_copies' => $copies,
                ]);

                // Fill in a missing ISBN, but never overwrite one a librarian typed in.
                if ($book->isbn === null) {
                    $book->update(['isbn' => self::sampleIsbn($i)]);
                }

                $authorIds = collect($authorNames)
                    ->map(fn (string $name) => Author::firstOrCreate(['name' => $name])->id);

                $book->authors()->syncWithoutDetaching($authorIds);
            }
        });
    }
}
