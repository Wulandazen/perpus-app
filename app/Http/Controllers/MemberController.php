<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class MemberController extends Controller
{
    /**
     * Menampilkan daftar anggota.
     */
    public function index(Request $request)
    {
        $members = Member::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis_nim', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Members/Index', [
            'members' => $members,
            'search' => $request->search,
        ]);
    }

    /**
     * Endpoint JSON untuk live search anggota.
     */
    public function search(Request $request)
    {
        $kataKunci = $request->query('q', '');

        $members = Member::where(function ($query) use ($kataKunci) {
            $query->where('nama', 'like', "%{$kataKunci}%")
                ->orWhere('nis_nim', 'like', "%{$kataKunci}%");
        })
            ->latest()
            ->limit(10)
            ->get([
                'id',
                'nama',
                'nis_nim',
                'no_hp',
                'alamat',
                'foto',
            ]);

        return response()->json($members);
    }

    /**
     * Endpoint JSON untuk validasi realtime NIS/NIM.
     */
    public function cekNis(Request $request)
    {
        $nisNim = $request->query('nis_nim', '');
        $abaikanId = $request->query('abaikan');

        $sudahDipakai = Member::where('nis_nim', $nisNim)
            ->when($abaikanId, function ($query, $id) {
                $query->where('id', '!=', $id);
            })
            ->exists();

        return response()->json([
            'tersedia' => !$sudahDipakai,
        ]);
    }

    /**
     * Menampilkan form tambah anggota.
     */
    public function create()
    {
        return Inertia::render('Members/Create');
    }

    /**
     * Menyimpan anggota baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis_nim' => 'required|string|max:255|unique:members,nis_nim',
            'no_hp' => 'nullable|digits_between:8,15',
            'alamat' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:1024',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('members', 'member_photos');
        }

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail anggota.
     */
    public function show(Member $member)
    {
        return Inertia::render('Members/Show', [
            'member' => $member,
        ]);
    }

    /**
     * Menampilkan form edit anggota.
     */
    public function edit(Member $member)
    {
        return Inertia::render('Members/Edit', [
            'member' => $member,
        ]);
    }

    /**
     * Memperbarui data anggota.
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis_nim' => 'required|string|max:255|unique:members,nis_nim,' . $member->id,
            'no_hp' => 'nullable|digits_between:8,15',
            'alamat' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:1024',
        ]);

        if ($request->hasFile('foto')) {
            if ($member->foto) {
                Storage::disk('member_photos')->delete($member->foto);
                Storage::disk('public')->delete($member->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('members', 'member_photos');
        } else {
            unset($validated['foto']);
        }

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil diperbarui.');
    }

    /**
     * Menghapus anggota.
     */
    public function destroy(Member $member)
    {
        if ($member->foto) {
            Storage::disk('member_photos')->delete($member->foto);
            Storage::disk('public')->delete($member->foto);
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
