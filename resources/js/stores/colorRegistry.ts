import { create } from 'zustand';

interface ColorEntry {
    name: string;
    colorHex: string;
    type: string;
}

interface ColorRegistryState {
    registry: Record<number, ColorEntry>;
    initialize: (data: Record<number, ColorEntry>) => void;
    setColor: (id: number, hex: string) => void;
    getColor: (id: number | null) => string;
}

export const useColorRegistry = create<ColorRegistryState>((set, get) => ({
    registry: {},
    initialize: (data) => set({ registry: data }),
    setColor: (id, hex) =>
        set((state) => ({
            registry: {
                ...state.registry,
                [id]: { ...state.registry[id], colorHex: hex },
            },
        })),
    getColor: (id) => {
        if (id === null) return '#6B7280';
        return get().registry[id]?.colorHex ?? '#6B7280';
    },
}));
