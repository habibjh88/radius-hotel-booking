/**
 * Extension runtime (ADR-015).
 *
 * Publishes the pieces an add-on (Radius Hotel Booking Pro, a client add-on)
 * needs on `window.rtbp`, so the add-on reuses this plugin's components and
 * API client instead of bundling its own copies. Add-on bundles map imports
 * to these globals through webpack externals (`@rtbp/ui` → `window.rtbp.ui`)
 * and extend the app with the `rtbp.*` filters from `@wordpress/hooks`.
 *
 * Nothing here contains add-on features — it only exposes shared building
 * blocks, which keeps the free plugin free of locked code.
 */
import React, { lazy } from 'react';
import * as hooks from '@wordpress/hooks';
import * as ReactQuery from '@tanstack/react-query';
import {
	Link,
	NavLink,
	Navigate,
	useLocation,
	useNavigate,
	useParams,
	useSearchParams,
} from 'react-router-dom';

import api from '@/api/client';
import * as access from '@/lib/access';
import * as format from '@/lib/format';
import * as sound from '@/lib/sound';
import * as status from '@/lib/status';
import { queryClient } from '@/lib/query-client';
import { toast, toastError } from '@/lib/toast';
import { cn } from '@/lib/utils';
import { useContentFields } from '@/components/common/ContentLanguage';
import CalendarGrid from '@/components/common/CalendarGrid';
import DateTime from '@/components/common/DateTime';
import EmptyState from '@/components/common/EmptyState';
import FilterTabs from '@/components/common/FilterTabs';
import MediaField from '@/components/common/MediaField';
import GalleryField from '@/components/common/GalleryField';
import TagInput from '@/components/common/TagInput';
import GuestLink from '@/components/common/GuestLink';
import Money from '@/components/common/Money';
import Panel from '@/components/common/Panel';
import SegmentedControl from '@/components/common/SegmentedControl';
import SettingsSection from '@/components/common/SettingsSection';
import StatCard from '@/components/common/StatCard';
import { Field, FormSection } from '@/components/common/Form';
import { NumberInput, ToggleRow } from '@/modules/Settings/sections/fields';
import StatusBadge from '@/components/common/StatusBadge';
import { usePageActions } from '@/components/layout/PageActions';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
	Card,
	CardContent,
	CardDescription,
	CardFooter,
	CardHeader,
	CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { NumberStepper } from '@/components/ui/number-stepper';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import { Skeleton } from '@/components/ui/skeleton';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';
import * as phone from '@/lib/phone';
import { useFloors, useRoomTypes, useTypeRooms } from '@/modules/Rooms/api';
import { useFreeRoomsFor } from '@/modules/Bookings/api';
import IconField from '@/components/icons/IconField';
import LucideIcon from '@/components/icons/LucideIcon';

// Heavier components are published lazily so they stay out of the initial
// bundle; they render inside the app's Suspense boundaries like any screen.
const ConfirmDialog = lazy( () =>
	import( '@/components/common/ConfirmDialog' )
);
const DataTable = lazy( () => import( '@/components/common/DataTable' ) );
// M09: notes carry react-query hooks and several composites: lazy too.
const NotesPanel = lazy( () => import( '@/components/common/NotesPanel' ) );
// R1-T14: a record's "Notes and history" button + drawer (<RecordHistory type="…" id={ … } />).
const RecordHistory = lazy( () =>
	import( '@/components/common/RecordHistory' )
);
const DateRangePicker = lazy( () =>
	import( '@/components/common/DateRangePicker' )
);
// recharts lives only in this chunk: add-on reports reuse it (M10).
const ReportChart = lazy( () => import( '@/components/common/ReportChart' ) );

/**
 * Lazy stand-ins for every named export of a module, so a family of Radix
 * parts (Dialog, DialogContent, …) is published under its usual names but
 * loaded, as one chunk, the first time any of them renders. Eager, the four
 * families below would add about 220 KB to every page.
 *
 * @param {Function} load  Dynamic import of the module.
 * @param {string[]} names Export names.
 * @return {Object} Name => lazy component.
 */
function lazyParts( load, names ) {
	return Object.fromEntries(
		names.map( ( name ) => [
			name,
			lazy( () =>
				load().then( ( module ) => ( { default: module[ name ] } ) )
			),
		] )
	);
}

// Pulls in the Radix popover: lazy, like the families below.
const PriceBreakdownParts = lazyParts(
	() => import( '@/components/common/PriceBreakdown' ),
	[ 'PriceBreakdown', 'PriceBreakdownPopover' ]
);

// Date / time pickers (Radix popover + calendar): lazy, wrap in Suspense.
const PickerParts = lazyParts(
	() => import( '@/components/common/DatePicker' ),
	[ 'DatePicker', 'TimePicker', 'DateTimePicker' ]
);

// Phone field with country picker and validation (libphonenumber-js): lazy, wrap in Suspense.
const PhoneParts = lazyParts(
	() => import( '@/components/common/PhoneInput' ),
	[ 'PhoneInput', 'CountryPicker', 'CountryMultiPicker' ]
);

// The icon library (all Lucide icons): lazy, wrap in Suspense. LucideIcon and
// IconField are light (IconField loads the library on first use).
const IconParts = lazyParts(
	() => import( '@/components/icons/IconPicker' ),
	[ 'default' ]
);

const DialogParts = lazyParts(
	() => import( '@/components/ui/dialog' ),
	[
		'Dialog',
		'DialogPortal',
		'DialogOverlay',
		'DialogTrigger',
		'DialogClose',
		'DialogContent',
		'DialogHeader',
		'DialogFooter',
		'DialogTitle',
		'DialogDescription',
	]
);

const DropdownMenuParts = lazyParts(
	() => import( '@/components/ui/dropdown-menu' ),
	[
		'DropdownMenu',
		'DropdownMenuTrigger',
		'DropdownMenuContent',
		'DropdownMenuItem',
		'DropdownMenuCheckboxItem',
		'DropdownMenuRadioItem',
		'DropdownMenuLabel',
		'DropdownMenuSeparator',
		'DropdownMenuShortcut',
		'DropdownMenuGroup',
		'DropdownMenuPortal',
		'DropdownMenuSub',
		'DropdownMenuSubContent',
		'DropdownMenuSubTrigger',
		'DropdownMenuRadioGroup',
	]
);

const SelectParts = lazyParts(
	() => import( '@/components/ui/select' ),
	[
		'Select',
		'SelectGroup',
		'SelectValue',
		'SelectTrigger',
		'SelectContent',
		'SelectLabel',
		'SelectItem',
		'SelectSeparator',
		'SelectScrollUpButton',
		'SelectScrollDownButton',
	]
);

// Checkbox and radio group (Radix): lazy, wrap in Suspense.
const CheckboxParts = lazyParts(
	() => import( '@/components/ui/checkbox' ),
	[ 'Checkbox' ]
);
const RadioParts = lazyParts(
	() => import( '@/components/ui/radio-group' ),
	[ 'RadioGroup', 'RadioGroupItem' ]
);

// A small anchored panel (Radix popover): lazy, wrap in Suspense.
const PopoverParts = lazyParts(
	() => import( '@/components/ui/popover' ),
	[ 'Popover', 'PopoverTrigger', 'PopoverContent' ]
);

const TabsParts = lazyParts(
	() => import( '@/components/ui/tabs' ),
	[ 'Tabs', 'TabsList', 'TabsTrigger', 'TabsContent' ]
);

// M07: side-panel editors for add-on screens (e.g. Pro's pricing rules).
const SheetParts = lazyParts(
	() => import( '@/components/ui/sheet' ),
	[
		'Sheet',
		'SheetContent',
		'SheetHeader',
		'SheetFooter',
		'SheetTitle',
		'SheetDescription',
		'SheetClose',
	]
);

/**
 * Attach the runtime to `window.rtbp`. Runs once, before the app renders, so
 * add-on scripts (which depend on the admin handle) can use it immediately.
 *
 * @return {Object} The runtime.
 */
export function publishRuntime() {
	const runtime = {
		version: 1,
		// WordPress's shared React (the same object as window.React). Builds
		// made with @wordpress/scripts get it through the `react` script
		// dependency anyway; this is for bundles made any other way.
		React,
		hooks,
		// The app's router (HashRouter): add-on screens must use this copy, a
		// bundled one would not see the app's router context.
		router: {
			Link,
			NavLink,
			Navigate,
			useLocation,
			useNavigate,
			useParams,
			useSearchParams,
		},
		ui: {
			...DialogParts,
			...DropdownMenuParts,
			...SelectParts,
			...TabsParts,
			...SheetParts,
			...PopoverParts,
			...CheckboxParts,
			...RadioParts,
			// A guest's name linking to their record when the user may open it.
			GuestLink,
			Badge,
			// M08: dates × rows with sticky headers (the availability calendar).
			CalendarGrid,
			// M09: a record's author-stamped notes (<NotesPanel type="…" id={ … } />).
			NotesPanel,
			RecordHistory,
			ConfirmDialog,
			DataTable,
			DateRangePicker,
			// Shadcn date, time and date + time pickers (`Y-m-d`, `HH:MM`, `Y-m-dTHH:MM`).
			...PickerParts,
			// Phone number field (E.164 value; Settings → Phone numbers).
			...PhoneParts,
			// Lucide icons by name (`wifi`), the icon setting and the icon library.
			LucideIcon,
			IconField,
			IconPicker: IconParts.default,
			// M10: the reports' bar chart (lazy: wrap in Suspense).
			ReportChart,
			Field,
			DateTime,
			FilterTabs,
			Money,
			FormSection,
			Button,
			Card,
			CardContent,
			CardDescription,
			CardFooter,
			CardHeader,
			CardTitle,
			Input,
			Label,
			Separator,
			StatusBadge,
			Switch,
			EmptyState,
			MediaField,
			GalleryField,
			TagInput,
			// M07: "why this price?" (inline and as a popover), lazy.
			...PriceBreakdownParts,
			// Settings field rows (a number with its unit; an on/off row).
			NumberInput,
			// A − | value | + number (counts, minutes); not for money.
			NumberStepper,
			ToggleRow,
			Panel,
			SegmentedControl,
			SettingsSection,
			Skeleton,
			StatCard,
			Textarea,
		},
		lib: {
			// M13: useAccess( key ), canAccess( keys ), refreshAccess().
			access,
			api,
			cn,
			format,
			// Phone settings and checks: phone.isPhoneValid( value ), phone.phoneConfig().
			phone,
			// The new-booking sound: sound.playNotificationSound( url ).
			sound,
			// Room types, floors and a type's rooms (shared react-query cache).
			rooms: { useFloors, useRoomTypes, useTypeRooms },
			// The rooms a booked room could go to (`purpose` check_in | move).
			bookings: { useFreeRoomsFor },
			status,
			toast,
			toastError,
			queryClient,
			// Put buttons in the top bar from an add-on screen.
			usePageActions,
			// Language switch for the hotel's own text (room types, floors…):
			// see components/common/ContentLanguage.jsx.
			useContentFields,
			// react-hook-form + zod are heavy, so they load on demand:
			// `const { useZodForm, applyServerErrors, z } = await rtbp.lib.loadForms()`,
			// typically inside the add-on's lazy screen module.
			loadForms: () => import( '@/lib/forms' ),
		},
		// Add-ons import '@tanstack/react-query' as an external mapped here, so
		// they share this instance and its cache (one QueryClientProvider).
		ReactQuery,
	};

	window.rtbp = { ...( window.rtbp || {} ), ...runtime };

	return window.rtbp;
}
