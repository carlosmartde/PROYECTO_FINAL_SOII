<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Category;
use App\Models\AuditLog;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Contact::where('user_id', auth()->id());

        // Búsqueda por nombre o teléfono
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filtrar por categoría
        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }

        $contacts = $query->with('image', 'categories')->paginate(15);
        $categories = Category::where('user_id', auth()->id())
            ->orWhere('is_predefined', true)
            ->get();
        $trashedCount = Contact::onlyTrashed()->where('user_id', auth()->id())->count();

        return view('contactos.index', compact('contacts', 'categories', 'trashedCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('user_id', auth()->id())
            ->orWhere('is_predefined', true)
            ->get();
        return view('contactos.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('contacts')->where(function ($query) {
                    return $query->where('user_id', auth()->id());
                }),
            ],
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'categories' => 'nullable|array',
        ]);

        $contact = Contact::create([
            'user_id' => auth()->id(),
            ...$validated,
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('contacts', 'public');
            $contact->image()->create(['image_path' => $path]);
        }

        if (!empty($validated['categories'])) {
            $contact->categories()->attach($validated['categories']);
        }

        // Auditoría
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'table_name' => 'contacts',
            'record_id' => $contact->id,
            'new_values' => $contact->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('contactos.index')->with('success', 'Contacto creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contacto)
    {
        abort_if($contacto->user_id !== auth()->id(), 403);
        return view('contactos.show', ['contact' => $contacto]);
    }

    public function edit(Contact $contacto)
    {
        abort_if($contacto->user_id !== auth()->id(), 403);
        $categories = Category::where('user_id', auth()->id())
            ->orWhere('is_predefined', true)
            ->get();
        return view('contactos.edit', ['contact' => $contacto, 'categories' => $categories]);
    }

    public function update(Request $request, Contact $contacto)
    {
        abort_if($contacto->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('contacts')->ignore($contacto->id)->where(function ($query) {
                    return $query->where('user_id', auth()->id());
                }),
            ],
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'categories' => 'nullable|array',
        ]);

        $oldValues = $contacto->toArray();
        $contacto->update($validated);

        if ($request->hasFile('image')) {
            if ($contacto->image) {
                Storage::disk('public')->delete($contacto->image->image_path);
                $contacto->image()->delete();
            }
            $path = $request->file('image')->store('contacts', 'public');
            $contacto->image()->create(['image_path' => $path]);
        }

        if (isset($validated['categories'])) {
            $contacto->categories()->sync($validated['categories']);
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'table_name' => 'contacts',
            'record_id' => $contacto->id,
            'old_values' => $oldValues,
            'new_values' => $contacto->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('contactos.index')->with('success', 'Contacto actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contacto, Request $request)
    {
        abort_if($contacto->user_id !== auth()->id(), 403);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'table_name' => 'contacts',
            'record_id' => $contacto->id,
            'old_values' => $contacto->toArray(),
            'new_values' => null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $contacto->delete();
        return redirect()->route('contactos.index')->with('success', 'Contacto movido a la papelera exitosamente');
    }

    public function trash()
    {
        $contacts = Contact::onlyTrashed()
            ->where('user_id', auth()->id())
            ->with('image', 'categories')
            ->paginate(15);

        return view('contactos.trash', compact('contacts'));
    }

    public function restore($id)
    {
        $contacto = Contact::withTrashed()->where('user_id', auth()->id())->findOrFail($id);
        $contacto->restore();

        return redirect()->route('contactos.trash')->with('success', 'Contacto restaurado correctamente');
    }

    public function forceDelete($id)
    {
        $contacto = Contact::withTrashed()->where('user_id', auth()->id())->findOrFail($id);

        if ($contacto->image) {
            Storage::disk('public')->delete($contacto->image->image_path);
        }

        $contacto->categories()->detach();
        $contacto->favorites()->delete();
        $contacto->forceDelete();

        return redirect()->route('contactos.trash')->with('success', 'Contacto eliminado permanentemente');
    }

    public function download(Contact $contacto)
    {
        abort_if($contacto->user_id !== auth()->id(), 403);
        abort_if(!$contacto->image, 404);

        return response()->download(storage_path('app/public/' . $contacto->image->image_path));
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('csv_file');
        if (!$file || !$file->isValid()) {
            return redirect()->route('contactos.index')->with('error', 'Archivo CSV no válido. Intenta nuevamente.');
        }

        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return redirect()->route('contactos.index')->with('error', 'No se pudo leer el archivo CSV.');
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return redirect()->route('contactos.index')->with('error', 'El archivo CSV está vacío o tiene un formato inválido.');
        }

        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        $headerRow = fgetcsv($handle, 0, $delimiter);
        if (!$headerRow) {
            fclose($handle);
            return redirect()->route('contactos.index')->with('error', 'El archivo CSV está vacío o tiene un formato inválido.');
        }

        $header = array_map(function ($column) {
            $column = preg_replace('/^\xEF\xBB\xBF/', '', $column);
            $column = trim($column);
            return str_replace([' ', '-', '__', '/', '\\'], '_', strtolower($column));
        }, $headerRow);

        $aliases = [
            'first_name' => ['first_name', 'firstname', 'nombre', 'first name'],
            'last_name' => ['last_name', 'lastname', 'apellido', 'last name'],
            'phone' => ['phone', 'telefono', 'teléfono', 'phone_number', 'phone number'],
            'email' => ['email', 'correo', 'correo_electronico', 'correo electrónico', 'mail'],
            'address' => ['address', 'direccion', 'dirección', 'address'],
            'city' => ['city', 'ciudad'],
            'country' => ['country', 'pais', 'país'],
            'notes' => ['notes', 'notas', 'comentarios'],
            'category' => ['category', 'categoria', 'categoría'],
        ];

        $normalizedHeader = [];
        foreach ($header as $index => $column) {
            $column = trim($column);
            foreach ($aliases as $key => $variants) {
                if (in_array($column, $variants, true)) {
                    $normalizedHeader[$index] = $key;
                    break;
                }
            }
        }

        if (!in_array('first_name', $normalizedHeader, true) || !in_array('phone', $normalizedHeader, true)) {
            fclose($handle);
            return redirect()->route('contactos.index')->with('error', 'El CSV debe incluir al menos las columnas first_name y phone.');
        }

        $imported = 0;
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count($row) === 1 && trim($row[0]) === '') {
                continue;
            }

            $data = [];
            foreach ($normalizedHeader as $index => $field) {
                $data[$field] = isset($row[$index]) ? trim($row[$index]) : null;
            }

            if (empty($data['first_name']) || empty($data['phone'])) {
                continue;
            }

            $data['phone'] = preg_replace('/\s+/', '', $data['phone']);

            $contact = Contact::updateOrCreate([
                'user_id' => auth()->id(),
                'phone' => $data['phone'],
            ], [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'] ?? '',
                'email' => $data['email'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            if (!empty($data['category'])) {
                $category = Category::firstOrCreate([
                    'user_id' => auth()->id(),
                    'name' => $data['category'],
                ], [
                    'color' => '#6B7280',
                    'icon' => 'tag',
                    'is_predefined' => false,
                ]);
                $contact->categories()->syncWithoutDetaching([$category->id]);
            }

            $imported++;
        }

        fclose($handle);

        return redirect()->route('contactos.index')->with('success', "Importación completada. Se importaron {$imported} contacto(s). ");
    }

    public function advancedSearch(Request $request)
    {
        $query = Contact::where('user_id', auth()->id());

        if ($request->filled('name')) {
            $query->where('first_name', 'like', "%{$request->name}%")
                  ->orWhere('last_name', 'like', "%{$request->name}%");
        }

        if ($request->filled('phone')) {
            $query->where('phone', 'like', "%{$request->phone}%");
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }

        if ($request->filled('favorite')) {
            $query->where('is_favorite', true);
        }

        $contacts = $query->with('image', 'categories')->paginate(15);
        $categories = Category::where('user_id', auth()->id())
            ->orWhere('is_predefined', true)
            ->get();
        $trashedCount = Contact::onlyTrashed()->where('user_id', auth()->id())->count();

        return view('contactos.index', compact('contacts', 'categories', 'trashedCount'));
    }

    public function export()
    {
        $contacts = Contact::where('user_id', auth()->id())->get();
        $csvFileName = 'contactos_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['first_name', 'last_name', 'phone', 'email', 'address', 'city', 'country', 'notes'];

        $callback = function() use($contacts, $columns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns);

            foreach ($contacts as $contact) {
                fputcsv($file, [
                    $contact->first_name,
                    $contact->last_name,
                    $contact->phone,
                    $contact->email,
                    $contact->address,
                    $contact->city,
                    $contact->country,
                    $contact->notes
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        if (!class_exists(Dompdf::class) && file_exists(base_path('vendor/dompdf/dompdf/src/Dompdf.php'))) {
            require_once base_path('vendor/dompdf/dompdf/src/Dompdf.php');
        }

        $contacts = Contact::where('user_id', auth()->id())
            ->with('categories')
            ->get();

        $html = view('contactos.pdf', compact('contacts'))->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="contactos_' . now()->format('Y-m-d_H-i-s') . '.pdf"',
        ]);
    }
}
