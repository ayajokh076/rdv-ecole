<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Afficher les notifications de l'utilisateur connecté.
     */
    public function index(): View
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->with('appointment')
            ->latest()
            ->paginate(10);

        $unreadCount = Notification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    /**
     * Marquer une notification comme lue.
     */
    public function markAsRead(Notification $notification): RedirectResponse
    {
        $this->authorizeOwnership($notification);

        if (!$notification->read_at) {
            $notification->update([
                'read_at' => now(),
            ]);
        }

        return back()->with(
            'success',
            'Notification marquée comme lue.'
        );
    }

    /**
     * Marquer toutes les notifications comme lues.
     */
    public function markAllAsRead(): RedirectResponse
    {
        Notification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with(
            'success',
            'Toutes les notifications ont été marquées comme lues.'
        );
    }

    /**
     * Supprimer une notification.
     */
    public function destroy(Notification $notification): RedirectResponse
    {
        $this->authorizeOwnership($notification);

        $notification->delete();

        return back()->with(
            'success',
            'Notification supprimée avec succès.'
        );
    }

    /**
     * Vérifier que la notification appartient à l'utilisateur connecté.
     */
    private function authorizeOwnership(Notification $notification): void
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403, 'Vous ne pouvez pas accéder à cette notification.');
        }
    }
}
